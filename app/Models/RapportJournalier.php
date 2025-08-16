<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class RapportJournalier extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'numero_rapport',
        'date_rapport',
        'caisse_id',
        'solde_ouverture',
        'solde_fermeture',
        'solde_theorique',
        'ecart',
        'total_ventes_carburant',
        'total_ventes_boutique',
        'total_autres_recettes',
        'total_recettes',
        'total_depenses',
        'total_transferts_banque',
        'total_autres_sorties',
        'total_sorties',
        'detail_modes_paiement',
        'comptage_billets',
        'comptage_pieces',
        'comptage_total',
        'detail_comptage',
        'justification_ecart',
        'observations',
        'incidents_signales',
        'etabli_par',
        'verifie_par',
        'approuve_par',
        'date_etablissement',
        'date_verification',
        'date_approbation',
        'statut',
        'rapport_path',
        'user_creator_id',
    ];

    protected $casts = [
        'date_rapport' => 'date',
        'solde_ouverture' => 'decimal:2',
        'solde_fermeture' => 'decimal:2',
        'solde_theorique' => 'decimal:2',
        'ecart' => 'decimal:2',
        'total_ventes_carburant' => 'decimal:2',
        'total_ventes_boutique' => 'decimal:2',
        'total_autres_recettes' => 'decimal:2',
        'total_recettes' => 'decimal:2',
        'total_depenses' => 'decimal:2',
        'total_transferts_banque' => 'decimal:2',
        'total_autres_sorties' => 'decimal:2',
        'total_sorties' => 'decimal:2',
        'comptage_billets' => 'decimal:2',
        'comptage_pieces' => 'decimal:2',
        'comptage_total' => 'decimal:2',
        'detail_modes_paiement' => 'array',
        'detail_comptage' => 'array',
        'date_etablissement' => 'datetime',
        'date_verification' => 'datetime',
        'date_approbation' => 'datetime',
    ];

    // Relations
    public function caisse(): BelongsTo
    {
        return $this->belongsTo(Caisse::class);
    }

    public function etabliPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etabli_par');
    }

    public function verifiePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifie_par');
    }

    public function approuvePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approuve_par');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_creator_id');
    }

    // Scopes
    public function scopeBrouillon($query)
    {
        return $query->where('statut', 'brouillon');
    }

    public function scopeEtablis($query)
    {
        return $query->where('statut', 'etabli');
    }

    public function scopeVerifies($query)
    {
        return $query->where('statut', 'verifie');
    }

    public function scopeApprouves($query)
    {
        return $query->where('statut', 'approuve');
    }

    public function scopeAvecEcart($query)
    {
        return $query->where('ecart', '!=', 0);
    }

    public function scopeDuMois($query, $annee = null, $mois = null)
    {
        $annee = $annee ?: Carbon::now()->year;
        $mois = $mois ?: Carbon::now()->month;

        return $query->whereYear('date_rapport', $annee)
                    ->whereMonth('date_rapport', $mois);
    }

    // Méthodes métier
    public function genererNumeroRapport(): string
    {
        $annee = Carbon::parse($this->date_rapport)->format('Y');
        $mois = Carbon::parse($this->date_rapport)->format('m');

        $compteur = self::whereYear('date_rapport', $annee)
            ->whereMonth('date_rapport', $mois)
            ->count() + 1;

        return "RJ-{$annee}{$mois}-" . str_pad($compteur, 4, '0', STR_PAD_LEFT);
    }

    public function calculerTotaux(): void
    {
        $mouvements = $this->caisse->getMouvementsDuJour($this->date_rapport)->valides();

        // Recettes par catégorie
        $this->total_ventes_carburant = $mouvements->clone()
            ->entrees()
            ->where('categorie_mouvement', 'vente_carburant')
            ->sum('montant');

        $this->total_ventes_boutique = $mouvements->clone()
            ->entrees()
            ->where('categorie_mouvement', 'vente_boutique')
            ->sum('montant');

        $this->total_autres_recettes = $mouvements->clone()
            ->entrees()
            ->whereNotIn('categorie_mouvement', ['vente_carburant', 'vente_boutique'])
            ->sum('montant');

        $this->total_recettes = $this->total_ventes_carburant +
                               $this->total_ventes_boutique +
                               $this->total_autres_recettes;

        // Sorties par catégorie
        $this->total_depenses = $mouvements->clone()
            ->sorties()
            ->where('categorie_mouvement', 'paiement_depense')
            ->sum('montant');

        $this->total_transferts_banque = $mouvements->clone()
            ->sorties()
            ->where('categorie_mouvement', 'transfert_sortant')
            ->sum('montant');

        $this->total_autres_sorties = $mouvements->clone()
            ->sorties()
            ->whereNotIn('categorie_mouvement', ['paiement_depense', 'transfert_sortant'])
            ->sum('montant');

        $this->total_sorties = $this->total_depenses +
                              $this->total_transferts_banque +
                              $this->total_autres_sorties;

        // Calcul du solde théorique
        $this->solde_theorique = $this->solde_ouverture + $this->total_recettes - $this->total_sorties;

        // Calcul de l'écart
        $this->ecart = $this->solde_fermeture - $this->solde_theorique;

        // Détail des modes de paiement
        $this->calculerDetailModesPaiement();
    }

    private function calculerDetailModesPaiement(): void
    {
        $mouvements = $this->caisse->getMouvementsDuJour($this->date_rapport)
            ->valides()
            ->entrees()
            ->with('modePaiement');

        $detail = [];

        foreach ($mouvements->get() as $mouvement) {
            $modePaiement = $mouvement->modePaiement?->nom ?? 'Espèces';

            if (!isset($detail[$modePaiement])) {
                $detail[$modePaiement] = 0;
            }

            $detail[$modePaiement] += $mouvement->montant;
        }

        $this->detail_modes_paiement = $detail;
    }

    public function verifier(User $verificateur, ?string $observations = null): bool
    {
        if ($this->statut !== 'etabli') {
            return false;
        }

        $this->statut = 'verifie';
        $this->verifie_par = $verificateur->id;
        $this->date_verification = now();

        if ($observations) {
            $this->observations = ($this->observations ?? '') . "\n" . $observations;
        }

        $this->save();
        return true;
    }

    public function approuver(User $approbateur, ?string $observations = null): bool
    {
        if ($this->statut !== 'verifie') {
            return false;
        }

        $this->statut = 'approuve';
        $this->approuve_par = $approbateur->id;
        $this->date_approbation = now();

        if ($observations) {
            $this->observations = ($this->observations ?? '') . "\n" . $observations;
        }

        $this->save();
        return true;
    }

    public function rejeter(User $rejeteur, string $motif): bool
    {
        if (!in_array($this->statut, ['etabli', 'verifie'])) {
            return false;
        }

        $this->statut = 'rejete';
        $this->observations = ($this->observations ?? '') . "\nRejeté par {$rejeteur->name} : {$motif}";
        $this->save();
        return true;
    }

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'brouillon' => 'Brouillon',
            'etabli' => 'Établi',
            'verifie' => 'Vérifié',
            'approuve' => 'Approuvé',
            'rejete' => 'Rejeté',
            default => 'Inconnu',
        };
    }

    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'brouillon' => 'secondary',
            'etabli' => 'info',
            'verifie' => 'warning',
            'approuve' => 'success',
            'rejete' => 'danger',
            default => 'secondary',
        };
    }

    public function getEcartLibelleAttribute(): string
    {
        if ($this->ecart == 0) {
            return 'Équilibré';
        }

        $type = $this->ecart > 0 ? 'Excédent' : 'Déficit';
        $montant = number_format(abs($this->ecart), 0, ',', ' ');

        return "{$type} de {$montant} FCFA";
    }

    public function getEcartCouleurAttribute(): string
    {
        if ($this->ecart == 0) {
            return 'success';
        }

        return abs($this->ecart) > 10000 ? 'danger' : 'warning';
    }

    public function aUnEcartSignificatif(): bool
    {
        return abs($this->ecart) > 10000; // Écart > 10 000 FCFA
    }

    public function necessiteJustification(): bool
    {
        return $this->aUnEcartSignificatif() && empty($this->justification_ecart);
    }

    public function getTauxEcartAttribute(): float
    {
        if ($this->solde_theorique == 0) {
            return 0;
        }

        return ($this->ecart / $this->solde_theorique) * 100;
    }

    public function genererPDF(): string
    {
        // TODO: Implémenter la génération PDF avec DomPDF ou similaire
        // Pour le moment, retourne un chemin fictif
        $nomFichier = "rapport_journalier_{$this->numero_rapport}.pdf";
        $chemin = "storage/rapports_journaliers/{$nomFichier}";

        $this->rapport_path = $chemin;
        $this->save();

        return $chemin;
    }
}

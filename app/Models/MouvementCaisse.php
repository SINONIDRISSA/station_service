<?php

namespace App\Models;

use App\Traits\BelongsToStation;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class MouvementCaisse extends Model
{
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'numero_mouvement',
        'caisse_id',
        'type_mouvement',
        'categorie_mouvement',
        'montant',
        'solde_avant',
        'solde_apres',
        'date_mouvement',
        'heure_mouvement',
        'reference_externe',
        'type_reference',
        'description',
        'justification',
        'piece_jointe_path',
        'mode_paiement_id',
        'numero_cheque',
        'banque_cheque',
        'effectue_par',
        'valide_par',
        'date_validation',
        'valide',
        'user_creator_id',
        'station_id',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'solde_avant' => 'decimal:2',
        'solde_apres' => 'decimal:2',
        'date_mouvement' => 'date',
        'heure_mouvement' => 'datetime:H:i:s',
        'date_validation' => 'datetime',
        'valide' => 'boolean',
    ];

    // Relations
    public function caisse(): BelongsTo
    {
        return $this->belongsTo(Caisse::class);
    }

    public function modePaiement(): BelongsTo
    {
        return $this->belongsTo(ModeDePaiement::class, 'mode_paiement_id');
    }

    public function effectuePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'effectue_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_creator_id');
    }

    // Scopes
    public function scopeEntrees($query)
    {
        return $query->where('type_mouvement', 'entree');
    }

    public function scopeSorties($query)
    {
        return $query->where('type_mouvement', 'sortie');
    }

    public function scopeValides($query)
    {
        return $query->where('valide', true);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('valide', false);
    }

    public function scopeDuJour($query, $date = null)
    {
        $date = $date ?: Carbon::today();
        return $query->whereDate('date_mouvement', $date);
    }

    public function scopeParCategorie($query, string $categorie)
    {
        return $query->where('categorie_mouvement', $categorie);
    }

    public function scopeVentesCarburant($query)
    {
        return $query->where('categorie_mouvement', 'vente_carburant');
    }

    public function scopeVentesBoutique($query)
    {
        return $query->where('categorie_mouvement', 'vente_boutique');
    }

    public function scopeDepenses($query)
    {
        return $query->where('categorie_mouvement', 'paiement_depense');
    }

    // Méthodes métier
    public function genererNumeroMouvement(): string
    {
        $prefix = $this->type_mouvement === 'entree' ? 'ME' : 'MS';
        $annee = Carbon::now()->format('Y');
        $compteur = self::whereYear('created_at', $annee)->count() + 1;

        return "{$prefix}-{$annee}-" . str_pad($compteur, 4, '0', STR_PAD_LEFT);
    }

    public function valider(User $validateur): bool
    {
        if ($this->valide) {
            return false;
        }

        $this->valide = true;
        $this->valide_par = $validateur->id;
        $this->date_validation = now();
        $this->save();

        // Mettre à jour le solde de la caisse
        $this->caisse->mettreAJourSolde();

        return true;
    }

    public function annuler(User $annulateur, string $motif): bool
    {
        if ($this->valide) {
            return false; // Ne peut pas annuler un mouvement déjà validé
        }

        $this->justification = ($this->justification ?? '') . "\nAnnulé par {$annulateur->name} : {$motif}";
        $this->delete();

        return true;
    }

    public function getTypeLibelleAttribute(): string
    {
        return $this->type_mouvement === 'entree' ? 'Entrée' : 'Sortie';
    }

    public function getCategorieLibelleAttribute(): string
    {
        return match($this->categorie_mouvement) {
            'vente_carburant' => 'Vente Carburant',
            'vente_boutique' => 'Vente Boutique',
            'depot_initial' => 'Dépôt Initial',
            'retrait_banque' => 'Retrait Banque',
            'paiement_depense' => 'Paiement Dépense',
            'remboursement' => 'Remboursement',
            'correction' => 'Correction',
            'transfert_entrant' => 'Transfert Entrant',
            'transfert_sortant' => 'Transfert Sortant',
            'fond_de_caisse' => 'Fond de Caisse',
            'autres' => 'Autres',
            default => 'Non défini',
        };
    }

    public function getStatutLibelleAttribute(): string
    {
        return $this->valide ? 'Validé' : 'En attente';
    }

    public function getStatutCouleurAttribute(): string
    {
        return $this->valide ? 'success' : 'warning';
    }

    public function getMontantAvecSigneAttribute(): string
    {
        $signe = $this->type_mouvement === 'entree' ? '+' : '-';
        return $signe . number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    // Méthodes statiques pour créer des mouvements spécifiques
    public static function creerMouvementVente(
        Caisse $caisse,
        float $montant,
        string $typeVente,
        string $referenceVente,
        User $effectuePar,
        ?ModeDePaiement $modePaiement = null
    ): self {
        $mouvement = new self();
        $mouvement->numero_mouvement = $mouvement->genererNumeroMouvement();
        $mouvement->caisse_id = $caisse->id;
        $mouvement->type_mouvement = 'entree';
        $mouvement->categorie_mouvement = $typeVente === 'carburant' ? 'vente_carburant' : 'vente_boutique';
        $mouvement->montant = $montant;
        $mouvement->solde_avant = $caisse->solde_actuel;
        $mouvement->solde_apres = $caisse->solde_actuel + $montant;
        $mouvement->date_mouvement = Carbon::today();
        $mouvement->heure_mouvement = now();
        $mouvement->reference_externe = $referenceVente;
        $mouvement->type_reference = 'vente';
        $mouvement->description = "Vente {$typeVente} - Réf: {$referenceVente}";
        $mouvement->effectue_par = $effectuePar->id;
        $mouvement->mode_paiement_id = $modePaiement?->id;
        $mouvement->valide = true; // Les ventes sont automatiquement validées
        $mouvement->save();

        return $mouvement;
    }

    public static function creerMouvementDepense(
        Caisse $caisse,
        float $montant,
        string $referenceDepense,
        string $description,
        User $effectuePar,
        ?ModeDePaiement $modePaiement = null
    ): self {
        $mouvement = new self();
        $mouvement->numero_mouvement = $mouvement->genererNumeroMouvement();
        $mouvement->caisse_id = $caisse->id;
        $mouvement->type_mouvement = 'sortie';
        $mouvement->categorie_mouvement = 'paiement_depense';
        $mouvement->montant = $montant;
        $mouvement->solde_avant = $caisse->solde_actuel;
        $mouvement->solde_apres = $caisse->solde_actuel - $montant;
        $mouvement->date_mouvement = Carbon::today();
        $mouvement->heure_mouvement = now();
        $mouvement->reference_externe = $referenceDepense;
        $mouvement->type_reference = 'depense';
        $mouvement->description = $description;
        $mouvement->effectue_par = $effectuePar->id;
        $mouvement->mode_paiement_id = $modePaiement?->id;
        $mouvement->valide = false; // Les dépenses nécessitent validation
        $mouvement->save();

        return $mouvement;
    }

    public static function creerMouvementCorrection(
        Caisse $caisse,
        float $montant,
        string $typeCorrection, // 'entree' ou 'sortie'
        string $motif,
        User $effectuePar
    ): self {
        $mouvement = new self();
        $mouvement->numero_mouvement = $mouvement->genererNumeroMouvement();
        $mouvement->caisse_id = $caisse->id;
        $mouvement->type_mouvement = $typeCorrection;
        $mouvement->categorie_mouvement = 'correction';
        $mouvement->montant = abs($montant);
        $mouvement->solde_avant = $caisse->solde_actuel;

        if ($typeCorrection === 'entree') {
            $mouvement->solde_apres = $caisse->solde_actuel + $montant;
        } else {
            $mouvement->solde_apres = $caisse->solde_actuel - $montant;
        }

        $mouvement->date_mouvement = Carbon::today();
        $mouvement->heure_mouvement = now();
        $mouvement->description = "Correction de caisse : {$motif}";
        $mouvement->justification = $motif;
        $mouvement->effectue_par = $effectuePar->id;
        $mouvement->valide = false; // Les corrections nécessitent validation
        $mouvement->save();

        return $mouvement;
    }
}

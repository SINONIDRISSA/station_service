<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Vente extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'pompe_id',
        'pompiste_id',
        'equipe_id',
        'produit_id',
        'mode_de_paiement_id',
        'client_id',
        'index_pompe_id',
        'numero_vente',
        'date_heure_vente',
        'quantite',
        'prix_unitaire',
        'montant_total',
        'facturable',
        'numero_facture',
        'modes_paiement_details',
        'prix_automatique',
        'montant_remis',
        'ecart_montant',
        'numero_bon',
        'numero_ticket',
        'numero_carte',
        'reference_transaction',
        'index_avant_vente',
        'index_apres_vente',
        'statut',
        'validee_par',
        'date_validation',
        'observations',
    ];

    protected $casts = [
        'date_heure_vente' => 'datetime',
        'quantite' => 'decimal:3',
        'prix_unitaire' => 'decimal:2',
        'montant_total' => 'decimal:2',
        'montant_remis' => 'decimal:2',
        'ecart_montant' => 'decimal:2',
        'index_avant_vente' => 'decimal:3',
        'index_apres_vente' => 'decimal:3',
        'date_validation' => 'datetime',
        'facturable' => 'boolean',
        'prix_automatique' => 'boolean',
        'modes_paiement_details' => 'array',
    ];

    // Relations
    public function pompe(): BelongsTo
    {
        return $this->belongsTo(Pompe::class);
    }

    public function pompiste(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pompiste_id');
    }

    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function modeDePaiement(): BelongsTo
    {
        return $this->belongsTo(ModeDePaiement::class);
    }

    public function indexPompe(): BelongsTo
    {
        return $this->belongsTo(IndexPompe::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validee_par');
    }

    // Méthodes utilitaires
    public function genererNumeroVente()
    {
        $date = Carbon::now()->format('Ymd');
        $dernierNumero = static::whereDate('created_at', Carbon::today())
            ->max('numero_vente');

        if ($dernierNumero) {
            $numero = (int) substr($dernierNumero, -4) + 1;
        } else {
            $numero = 1;
        }

        return $date . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Impacte les stocks lors d'une vente
     */
    public function impacterStocks()
    {
        if ($this->statut !== 'validee' || !$this->quantite || !$this->pompe) {
            return false;
        }

        // Récupérer la première cuve de la pompe qui correspond au produit vendu
        $cuve = $this->pompe->cuves()
            ->where('produit_id', $this->produit_id)
            ->first();

        if (!$cuve) {
            throw new \Exception("Aucune cuve trouvée pour le produit {$this->produit->nom} sur la pompe {$this->pompe->nom}");
        }

        // Vérifier le stock disponible
        if ($cuve->quantiteNiveauActuel < $this->quantite) {
            throw new \Exception("Stock insuffisant dans la cuve {$cuve->numero}. Disponible: {$cuve->quantiteNiveauActuel}L, Demandé: {$this->quantite}L");
        }

        // Retirer le stock de la cuve (cela met automatiquement à jour le produit)
        return $cuve->retirerStock($this->quantite);
    }

    /**
     * Restaure les stocks lors de l'annulation d'une vente
     */
    public function restaurerStocks()
    {
        if ($this->statut === 'annulee' && $this->quantite && $this->pompe) {
            $cuve = $this->pompe->cuves()
                ->where('produit_id', $this->produit_id)
                ->first();

            if ($cuve) {
                $cuve->ajouterStock($this->quantite);
                return true;
            }
        }
        return false;
    }

    /**
     * Valide une vente et impacte les stocks
     */
    public function valider($validateurId = null)
    {
        if ($this->statut === 'en_attente') {
            $this->statut = 'validee';
            $this->validee_par = $validateurId;
            $this->date_validation = now();
            $this->save();

            // Impacter les stocks automatiquement
            $this->impacterStocks();

            return true;
        }
        return false;
    }

    /**
     * Annule une vente et restaure les stocks
     */
    public function annuler($raison = null)
    {
        if (in_array($this->statut, ['en_attente', 'validee'])) {
            $ancienStatut = $this->statut;

            $this->statut = 'annulee';
            $this->observations = $raison;
            $this->save();

            // Si la vente était validée, restaurer les stocks
            if ($ancienStatut === 'validee') {
                $this->restaurerStocks();
            }

            return true;
        }
        return false;
    }

    public function calculerMontantTotal()
    {
        $this->montant_total = $this->quantite * $this->prix_unitaire;
        return $this;
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'en_attente' => 'warning',
            'validee' => 'success',
            'annulee' => 'danger',
            default => 'secondary',
        };
    }

    public function getModePaiementInfoAttribute()
    {
        return match($this->modeDePaiement->modeDePaiement_nom ?? '') {
            'Bon' => $this->numero_bon ?? 'N/A',
            'Ticket' => $this->numero_ticket ?? 'N/A',
            'Carte' => $this->numero_carte ?? 'N/A',
            'Espèces' => 'Espèces',
            default => 'N/A',
        };
    }

    // Scopes
    public function scopeValidees($query)
    {
        return $query->where('statut', 'validee');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeAnnulees($query)
    {
        return $query->where('statut', 'annulee');
    }

    public function scopeParPompiste($query, $pompisteId)
    {
        return $query->where('pompiste_id', $pompisteId);
    }

    public function scopeParPompe($query, $pompeId)
    {
        return $query->where('pompe_id', $pompeId);
    }

    public function scopeParEquipe($query, $equipeId)
    {
        return $query->where('equipe_id', $equipeId);
    }

    public function scopeParProduit($query, $produitId)
    {
        return $query->where('produit_id', $produitId);
    }

    public function scopeParModePaiement($query, $modePaiementId)
    {
        return $query->where('mode_de_paiement_id', $modePaiementId);
    }

    public function scopeParPeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_heure_vente', [$debut, $fin]);
    }

    // Nouvelles méthodes pour la gestion améliorée

    /**
     * Applique automatiquement le prix du produit
     */
    public function appliquerPrixAutomatique()
    {
        if ($this->prix_automatique && $this->produit) {
            $this->prix_unitaire = $this->produit->prixVente;
            $this->calculerMontantTotal();
        }
    }

    /**
     * Génère un numéro de facture pour les clients spéciaux
     */
    public function genererNumeroFacture()
    {
        if ($this->facturable && $this->client) {
            $date = Carbon::now()->format('Ym');
            $dernierNumero = static::where('facturable', true)
                ->whereNotNull('numero_facture')
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month)
                ->max('numero_facture');

            if ($dernierNumero) {
                $numero = (int) substr($dernierNumero, -4) + 1;
            } else {
                $numero = 1;
            }

            $this->numero_facture = 'FAC' . $date . str_pad($numero, 4, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Ajoute un mode de paiement à la vente (pour multi-paiements)
     */
    public function ajouterModePaiement(string $mode, float $montant, array $details = [])
    {
        $paiements = $this->modes_paiement_details ?? [];

        $paiements[] = [
            'mode' => $mode,
            'montant' => $montant,
            'details' => $details,
            'date' => Carbon::now()->toISOString()
        ];

        $this->modes_paiement_details = $paiements;

        // Recalculer l'écart si on a le montant remis
        if ($this->montant_remis) {
            $this->calculerEcartMontant();
        }
    }

    /**
     * Calcule l'écart entre montant théorique et remis
     */
    public function calculerEcartMontant()
    {
        if ($this->montant_remis !== null) {
            $this->ecart_montant = $this->montant_remis - $this->montant_total;
        }
    }

    /**
     * Vérifie si le client peut acheter à crédit
     */
    public function verifierCreditClient(): bool
    {
        if (!$this->client || !$this->facturable) {
            return true; // Pas de contrainte pour ventes anonymes
        }

        return $this->client->peutAcheterACredit($this->montant_total);
    }

    /**
     * Applique la vente au crédit du client
     */
    public function appliquerCreditClient()
    {
        if ($this->client && $this->facturable && $this->statut === 'validee') {
            $this->client->ajouterCredit($this->montant_total, "Vente {$this->numero_vente}");
        }
    }

    /**
     * Accesseur pour le total des paiements multiples
     */
    public function getTotalPaiementsAttribute(): float
    {
        if (!$this->modes_paiement_details) {
            return 0;
        }

        return collect($this->modes_paiement_details)->sum('montant');
    }

    /**
     * Accesseur pour vérifier si la vente est soldée
     */
    public function getEstSoldeeAttribute(): bool
    {
        return abs($this->total_paiements - $this->montant_total) < 0.01;
    }

    // Events
    protected static function booted()
    {
        static::creating(function (Vente $vente) {
            if (empty($vente->numero_vente)) {
                $vente->numero_vente = $vente->genererNumeroVente();
            }

            // Appliquer le prix automatique si activé
            if ($vente->prix_automatique) {
                $vente->appliquerPrixAutomatique();
            }

            if (empty($vente->montant_total)) {
                $vente->calculerMontantTotal();
            }

            // Générer numéro de facture pour clients spéciaux
            if ($vente->facturable && $vente->client_id) {
                $vente->genererNumeroFacture();
            }

            // Vérifier le crédit client si applicable
            if (!$vente->verifierCreditClient()) {
                throw new \Exception("Limite de crédit dépassée pour le client {$vente->client->nom_complet}");
            }
        });

        static::updating(function (Vente $vente) {
            if ($vente->isDirty(['quantite', 'prix_unitaire'])) {
                $vente->calculerMontantTotal();
            }

            // Recalculer l'écart montant si modifié
            if ($vente->isDirty(['montant_total', 'montant_remis'])) {
                $vente->calculerEcartMontant();
            }

            // Gestion automatique des stocks lors du changement de statut
            if ($vente->isDirty('statut')) {
                $nouveauStatut = $vente->statut;
                $ancienStatut = $vente->getOriginal('statut');

                try {
                    // Si passage de en_attente vers validee
                    if ($ancienStatut === 'en_attente' && $nouveauStatut === 'validee') {
                        $vente->impacterStocks();
                        $vente->appliquerCreditClient(); // Appliquer au crédit client si applicable
                    }
                    // Si passage de validee vers annulee
                    elseif ($ancienStatut === 'validee' && $nouveauStatut === 'annulee') {
                        $vente->restaurerStocks();

                        // Restaurer le crédit client si applicable
                        if ($vente->client && $vente->facturable) {
                            $vente->client->payerCredit($vente->montant_total);
                        }
                    }
                } catch (\Exception $e) {
                    // En cas d'erreur, annuler la modification
                    throw new \Exception("Erreur lors de la gestion des stocks: " . $e->getMessage());
                }
            }
        });
    }
}

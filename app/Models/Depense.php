<?php

namespace App\Models;

use App\Models\BanqueBeneficiareDepenseReglement;
use App\Models\User;
use App\Models\Banque;
use App\Models\Beneficiaire;
use App\Models\Reglement;
use App\Models\Fournisseur;
use App\Models\ModeDePaiement;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Depense extends Model
{
    /** @use HasFactory<\Database\Factories\DepenseFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'libelle',
        'numero_depense',
        'categorie_depense',
        'sous_categorie',
        'date_depense',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'fournisseur_id',
        'numero_facture',
        'date_facture',
        'date_echeance',
        'mode_paiement_id',
        'statut_paiement',
        'date_paiement',
        'reference_paiement',
        'description',
        'justificatif_path',
        'facture_path',
        'notes',
        'approuve_par',
        'date_approbation',
        'recurrente',
        'frequence_recurrence',
        'prochaine_echeance',
        'actif'
    ];

    protected $casts = [
        'date_depense' => 'date',
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'date_paiement' => 'date',
        'date_approbation' => 'datetime',
        'prochaine_echeance' => 'date',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'recurrente' => 'boolean',
        'actif' => 'boolean',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function modePaiement(): BelongsTo
    {
        return $this->belongsTo(ModeDePaiement::class, 'mode_paiement_id');
    }

    public function approbateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approuve_par');
    }

    public function banque(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'banque_id');
    }

    public function beneficiaire(): BelongsTo
    {
        return $this->belongsTo(Beneficiaire::class, 'beneficiere_id');
    }

    public function reglement(): BelongsTo
    {
        return $this->belongsTo(Reglement::class, 'reglement_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(BanqueBeneficiareDepenseReglement::class);
    }

    // Méthodes utilitaires
    public function genererNumeroDepense()
    {
        $date = Carbon::now()->format('Ymd');
        $dernierNumero = static::whereDate('created_at', Carbon::today())
            ->max('numero_depense');

        if ($dernierNumero) {
            $numero = (int) substr($dernierNumero, -4) + 1;
        } else {
            $numero = 1;
        }

        return 'DEP' . $date . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    public function calculerMontantTTC()
    {
        if ($this->montant_ht !== null && $this->montant_tva !== null) {
            $this->montant_ttc = $this->montant_ht + $this->montant_tva;
        }
    }

    public function calculerTVA($tauxTVA = 18)
    {
        if ($this->montant_ht !== null) {
            $this->montant_tva = $this->montant_ht * ($tauxTVA / 100);
            $this->calculerMontantTTC();
        }
    }

    public function estEnRetard()
    {
        return $this->date_echeance &&
               $this->statut_paiement !== 'paye' &&
               Carbon::parse($this->date_echeance)->isPast();
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut_paiement) {
            'en_attente' => 'warning',
            'partiellement_paye' => 'info',
            'paye' => 'success',
            'annule' => 'secondary',
            'en_retard' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatutLabelAttribute()
    {
        return match($this->statut_paiement) {
            'en_attente' => 'En attente',
            'partiellement_paye' => 'Partiellement payé',
            'paye' => 'Payé',
            'annule' => 'Annulé',
            'en_retard' => 'En retard',
            default => $this->statut_paiement,
        };
    }

    public function getCategorieLibelleAttribute()
    {
        $categories = [
            'entretien_station' => 'Entretien Station',
            'entretien_pompes' => 'Entretien Pompes',
            'entretien_cuves' => 'Entretien Cuves',
            'fournitures_bureau' => 'Fournitures Bureau',
            'electricite' => 'Électricité',
            'eau' => 'Eau',
            'telephonie' => 'Téléphonie',
            'internet' => 'Internet',
            'assurance' => 'Assurance',
            'taxes_impots' => 'Taxes & Impôts',
            'salaires' => 'Salaires',
            'charges_sociales' => 'Charges Sociales',
            'transport' => 'Transport',
            'carburant_vehicules' => 'Carburant Véhicules',
            'equipements' => 'Équipements',
            'securite' => 'Sécurité',
            'nettoyage' => 'Nettoyage',
            'marketing' => 'Marketing',
            'formation' => 'Formation',
            'conseil_juridique' => 'Conseil Juridique',
            'autres' => 'Autres',
        ];

        return $categories[$this->categorie_depense] ?? $this->categorie_depense;
    }

    public function getJoursEcheanceAttribute()
    {
        if (!$this->date_echeance) {
            return null;
        }

        return Carbon::parse($this->date_echeance)->diffInDays(Carbon::today(), false);
    }

    // Scopes
    public function scopeEnAttente($query)
    {
        return $query->where('statut_paiement', 'en_attente');
    }

    public function scopePayees($query)
    {
        return $query->where('statut_paiement', 'paye');
    }

    public function scopeEnRetard($query)
    {
        return $query->where('statut_paiement', '!=', 'paye')
                    ->where('date_echeance', '<', Carbon::today());
    }

    public function scopeParCategorie($query, $categorie)
    {
        return $query->where('categorie_depense', $categorie);
    }

    public function scopeParPeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_depense', [$debut, $fin]);
    }

    public function scopeRecurrentes($query)
    {
        return $query->where('recurrente', true);
    }

    public function scopeAApprouver($query)
    {
        return $query->whereNull('approuve_par');
    }

    public function scopeApprouvees($query)
    {
        return $query->whereNotNull('approuve_par');
    }

    // Events
    protected static function booted()
    {
        static::creating(function (Depense $depense) {
            if (empty($depense->numero_depense)) {
                $depense->numero_depense = $depense->genererNumeroDepense();
            }
        });

        static::saving(function (Depense $depense) {
            $depense->calculerMontantTTC();

            // Mettre à jour le statut en retard si nécessaire
            if ($depense->estEnRetard() && $depense->statut_paiement === 'en_attente') {
                $depense->statut_paiement = 'en_retard';
            }
        });
    }
}

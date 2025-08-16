<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;

class DepotBancaire extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'depots_bancaires';

    protected $fillable = [
        'user_id',
        'banque_id',
        'numero_depot',
        'date_depot',
        'heure_depot',
        'montant_depose',
        'type_periode',
        'periode_debut',
        'periode_fin',
        'recette_calculee',
        'ecart_montant',
        'justification_ecart',
        'fiche_depot_path',
        'bordereau_remise_path',
        'recu_banque_path',
        'statut',
        'valide_par',
        'date_validation',
        'numero_compte',
        'numero_bordereau',
        'observations',
        'actif',
    ];

    protected $casts = [
        'date_depot' => 'date',
        'heure_depot' => 'datetime:H:i',
        'periode_debut' => 'date',
        'periode_fin' => 'date',
        'montant_depose' => 'decimal:2',
        'recette_calculee' => 'decimal:2',
        'ecart_montant' => 'decimal:2',
        'date_validation' => 'datetime',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function banque(): BelongsTo
    {
        return $this->belongsTo(Banque::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function depotVentes(): HasMany
    {
        return $this->hasMany(DepotVente::class);
    }

    public function ventes(): BelongsToMany
    {
        return $this->belongsToMany(Vente::class, 'depot_ventes')
            ->withPivot('montant_inclus', 'observations')
            ->withTimestamps();
    }

    // Méthodes utilitaires
    public function genererNumeroDepot()
    {
        $date = Carbon::now()->format('Ymd');
        $dernierNumero = static::whereDate('created_at', Carbon::today())
            ->max('numero_depot');

        if ($dernierNumero) {
            $numero = (int) substr($dernierNumero, -4) + 1;
        } else {
            $numero = 1;
        }

        return 'DEP' . $date . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    public function calculerRecettePeriode()
    {
        $recette = Vente::where('statut', 'validee')
            ->whereBetween('date_heure_vente', [
                $this->periode_debut . ' 00:00:00',
                $this->periode_fin . ' 23:59:59'
            ])
            ->sum('montant_total');

        $this->recette_calculee = $recette;
        $this->calculerEcart();

        return $recette;
    }

    public function calculerEcart()
    {
        if ($this->recette_calculee !== null && $this->montant_depose !== null) {
            $this->ecart_montant = $this->montant_depose - $this->recette_calculee;
        }
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'en_preparation' => 'secondary',
            'depose' => 'warning',
            'valide' => 'success',
            'rejete' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatutLabelAttribute()
    {
        return match($this->statut) {
            'en_preparation' => 'En préparation',
            'depose' => 'Déposé',
            'valide' => 'Validé',
            'rejete' => 'Rejeté',
            default => $this->statut,
        };
    }

    public function getTypePeriodeLabelAttribute()
    {
        return match($this->type_periode) {
            'jour' => 'Journalière',
            'semaine' => 'Hebdomadaire',
            'mois' => 'Mensuelle',
            default => $this->type_periode,
        };
    }

    public function getPeriodeLabelAttribute()
    {
        $debut = $this->periode_debut->format('d/m/Y');
        $fin = $this->periode_fin->format('d/m/Y');

        if ($debut === $fin) {
            return $debut;
        }

        return "{$debut} - {$fin}";
    }

    public function getEcartPercentageAttribute()
    {
        if ($this->recette_calculee && $this->recette_calculee > 0) {
            return round(($this->ecart_montant / $this->recette_calculee) * 100, 2);
        }

        return 0;
    }

    public function hasJustificatifs()
    {
        return $this->fiche_depot_path || $this->bordereau_remise_path || $this->recu_banque_path;
    }

    // Scopes
    public function scopeEnPreparation($query)
    {
        return $query->where('statut', 'en_preparation');
    }

    public function scopeDeposes($query)
    {
        return $query->where('statut', 'depose');
    }

    public function scopeValides($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopeRejetes($query)
    {
        return $query->where('statut', 'rejete');
    }

    public function scopeParPeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_depot', [$debut, $fin]);
    }

    public function scopeParBanque($query, $banqueId)
    {
        return $query->where('banque_id', $banqueId);
    }

    public function scopeParGerant($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeAvecEcarts($query)
    {
        return $query->whereNotNull('ecart_montant')
            ->where('ecart_montant', '!=', 0);
    }

    // Events
    protected static function booted()
    {
        static::creating(function (DepotBancaire $depot) {
            if (empty($depot->numero_depot)) {
                $depot->numero_depot = $depot->genererNumeroDepot();
            }
        });

        static::saving(function (DepotBancaire $depot) {
            $depot->calculerEcart();
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IndexPompe extends Model
{
    use HasFactory, HasUuids;

    // Constantes pour la gestion des écarts
    public const ECART_ACCEPTABLE = 50;
    public const ECART_MOYEN = 100;

    // Méthode pour la couleur d'écart
    public function getEcartColor(): string
    {
        if ($this->ecart_recette === null) {
            return 'gray';
        }
        $abs = abs($this->ecart_recette);
        if ($abs <= self::ECART_ACCEPTABLE) {
            return 'success';
        }
        if ($abs <= self::ECART_MOYEN) {
            return 'warning';
        }
        return 'danger';
    }

    // Relation cuve
    public function cuve(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Cuve::class);
    }
    use HasFactory, HasUuids;

    protected $table = 'index_pompes';

    protected $fillable = [
        'pompe_id',
        'pompiste_id',
        'equipe_id',
        'date_service',
        'heure_debut',
        'heure_fin',
        'index_debut',
        'index_fin',
        'litres_vendus',
        'recette_theorique',
        'recette_remise',
        'ecart_recette',
        'detail_paiements_remis',
        'valide_par',
        'date_validation',
        'commentaire_validation',
        'statut',
        'observations',
        // Nouveaux champs de validation
        'heure_validation',
        'validateur_id',
        'prix_unitaire_reel',
        'controle_effectue',
        'anomalies_detectees',
        'ecart_autorise',
        'justification_ecart',
        'ecart_valide',
        'statut_validation',
        'date_cloture_definitive',
    ];

    protected $casts = [
        'date_service' => 'date',
        'index_debut' => 'decimal:3',
        'index_fin' => 'decimal:3',
        'litres_vendus' => 'decimal:3',
        'recette_theorique' => 'decimal:2',
        'recette_remise' => 'decimal:2',
        'ecart_recette' => 'decimal:2',
        'detail_paiements_remis' => 'array',
        'date_validation' => 'datetime',
        // Nouveaux champs
        'heure_validation' => 'datetime',
        'prix_unitaire_reel' => 'decimal:3',
        'controle_effectue' => 'boolean',
        'ecart_autorise' => 'decimal:2',
        'ecart_valide' => 'boolean',
        'date_cloture_definitive' => 'datetime',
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

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function nouveauValidateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    // Méthodes utilitaires
    public function calculerLitresVendus()
    {
        if ($this->index_fin && $this->index_debut) {
            $this->litres_vendus = $this->index_fin - $this->index_debut;
            $this->save();
        }
    }

    public function getTotalVentesAttribute()
    {
        return $this->ventes()->sum('montant_total');
    }

    /**
     * Calcule automatiquement la recette théorique basée sur les ventes
     */
    public function calculerRecetteTheorique()
    {
        $this->recette_theorique = $this->ventes()
            ->where('statut', 'validee')
            ->sum('montant_total');
        $this->save();
    }

    /**
     * Calcule l'écart entre recette théorique et remise
     */
    public function calculerEcartRecette()
    {
        if ($this->recette_remise !== null && $this->recette_theorique !== null) {
            $this->ecart_recette = $this->recette_remise - $this->recette_theorique;
            $this->save();
        }
    }

    /**
     * Termine le service et calcule les totaux
     */
    public function terminerService(float $indexFin, float $recetteRemise, array $detailPaiements = [])
    {
        $this->index_fin = $indexFin;
        $this->recette_remise = $recetteRemise;
        $this->detail_paiements_remis = $detailPaiements;
        $this->statut = 'termine';
        $this->heure_fin = now()->format('H:i:s');

        $this->calculerLitresVendus();
        $this->calculerRecetteTheorique();
        $this->calculerEcartRecette();

        $this->save();
    }

    /**
     * Valide le service par un admin
     */
    public function validerService(string $adminId, string $commentaire = '')
    {
        $this->valide_par = $adminId;
        $this->date_validation = now();
        $this->commentaire_validation = $commentaire;
        $this->save();
    }

    /**
     * Validation complète avec nouveau système
     */
    public function validerServiceComplet(string $validateurId, array $donneesValidation = [])
    {
        $this->validateur_id = $validateurId;
        $this->heure_validation = now();
        $this->statut_validation = 'valide';

        if (isset($donneesValidation['commentaire'])) {
            $this->commentaire_validation = $donneesValidation['commentaire'];
        }

        if (isset($donneesValidation['prix_unitaire_reel'])) {
            $this->prix_unitaire_reel = $donneesValidation['prix_unitaire_reel'];
        }

        if (isset($donneesValidation['controle_effectue'])) {
            $this->controle_effectue = $donneesValidation['controle_effectue'];
        }

        if (isset($donneesValidation['anomalies'])) {
            $this->anomalies_detectees = $donneesValidation['anomalies'];
        }

        if (isset($donneesValidation['ecart_autorise'])) {
            $this->ecart_autorise = $donneesValidation['ecart_autorise'];
        }

        if (isset($donneesValidation['justification_ecart'])) {
            $this->justification_ecart = $donneesValidation['justification_ecart'];
        }

        // Valider l'écart automatiquement si dans la tolérance
        if ($this->ecart_recette !== null && $this->ecart_autorise !== null) {
            $this->ecart_valide = abs($this->ecart_recette) <= $this->ecart_autorise;
        }

        $this->save();
    }

    /**
     * Clôture définitive du service
     */
    public function cloturerDefinitivement()
    {
        $this->date_cloture_definitive = now();
        $this->statut = 'cloture';
        $this->save();
    }

    /**
     * Vérifie si le service peut être validé
     */
    public function peutEtreValide(): bool
    {
        return $this->statut === 'termine' &&
               $this->statut_validation === 'en_attente' &&
               $this->index_fin !== null &&
               $this->recette_remise !== null;
    }

    /**
     * Vérifie si l'écart est dans les tolérances
     */
    public function ecartDansTolerances(): bool
    {
        if ($this->ecart_recette === null || $this->ecart_autorise === null) {
            return false;
        }

        return abs($this->ecart_recette) <= $this->ecart_autorise;
    }

    /**
     * Démarre un nouveau service
     */
    public static function demarrerService(string $pompeId, string $pompisteId, string $equipeId, float $indexDebut)
    {
        return static::create([
            'pompe_id' => $pompeId,
            'pompiste_id' => $pompisteId,
            'equipe_id' => $equipeId,
            'date_service' => today(),
            'heure_debut' => now()->format('H:i:s'),
            'index_debut' => $indexDebut,
            'statut' => 'en_cours',
        ]);
    }

    /**
     * Accesseurs pour les détails de paiement
     */
    public function getMontantEspecesAttribute(): float
    {
        $details = $this->detail_paiements_remis ?? [];
        return collect($details)->where('type', 'especes')->sum('montant');
    }

    public function getMontantBonsAttribute(): float
    {
        $details = $this->detail_paiements_remis ?? [];
        return collect($details)->where('type', 'bons')->sum('montant');
    }

    public function getMontantCartesAttribute(): float
    {
        $details = $this->detail_paiements_remis ?? [];
        return collect($details)->where('type', 'cartes')->sum('montant');
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'en_cours' => 'warning',
            'termine' => 'success',
            'suspendu' => 'danger',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopeEnCours($query)
    {
        return $query->where('statut', 'en_cours');
    }

    public function scopeTermine($query)
    {
        return $query->where('statut', 'termine');
    }

    public function scopeParDate($query, $date)
    {
        return $query->where('date_service', $date);
    }

    public function scopeParPompiste($query, $pompisteId)
    {
        return $query->where('pompiste_id', $pompisteId);
    }

    public function scopeParPompe($query, $pompeId)
    {
        return $query->where('pompe_id', $pompeId);
    }

    // Nouveaux scopes pour la validation
    public function scopeEnAttenteValidation($query)
    {
        return $query->where('statut_validation', 'en_attente');
    }

    public function scopeValides($query)
    {
        return $query->where('statut_validation', 'valide');
    }

    public function scopeAvecEcartsDansTolerances($query)
    {
        return $query->where('ecart_valide', true);
    }

    public function scopeAvecEcartsHorsTolerances($query)
    {
        return $query->where('ecart_valide', false);
    }

    public function scopeControlesEffectues($query)
    {
        return $query->where('controle_effectue', true);
    }
}

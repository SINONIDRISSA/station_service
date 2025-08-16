<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nom',
        'code',
        'adresse',
        'ville',
        'region',
        'pays',
        'telephone',
        'email',
        'responsable_nom',
        'responsable_telephone',
        'responsable_email',
        'configuration',
        'active',
        'date_ouverture',
        'latitude',
        'longitude',
        'description',
        'user_creator_id',
    ];

    protected $casts = [
        'configuration' => 'array',
        'active' => 'boolean',
        'date_ouverture' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    protected $dates = [
        'date_ouverture',
    ];

    // Relations
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function caisses(): HasMany
    {
        return $this->hasMany(Caisse::class);
    }

    public function pompes(): HasMany
    {
        return $this->hasMany(Pompe::class);
    }

    public function cuves(): HasMany
    {
        return $this->hasMany(Cuve::class);
    }

    public function mouvementCaisses(): HasMany
    {
        return $this->hasMany(MouvementCaisse::class);
    }

    public function transfertFonds(): HasMany
    {
        return $this->hasMany(TransfertFond::class);
    }

    public function rapportJournaliers(): HasMany
    {
        return $this->hasMany(RapportJournalier::class);
    }

    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class);
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_creator_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('active', false);
    }

    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    // Méthodes utilitaires
    public function getFullAddressAttribute()
    {
        return $this->adresse . ', ' . $this->ville . ', ' . $this->region . ', ' . $this->pays;
    }

    public function isActive()
    {
        return $this->active;
    }

    public function getConfigurationValue($key, $default = null)
    {
        return $this->configuration[$key] ?? $default;
    }

    public function setConfigurationValue($key, $value)
    {
        $config = $this->configuration ?? [];
        $config[$key] = $value;
        $this->configuration = $config;
        $this->save();
    }

    public function getDevise()
    {
        return $this->getConfigurationValue('devise', 'XOF');
    }

    public function getLangue()
    {
        return $this->getConfigurationValue('langue', 'fr');
    }

    public function getTimezone()
    {
        return $this->getConfigurationValue('timezone', 'Africa/Ouagadougou');
    }

    // Statistiques
    public function getTotalCaisses()
    {
        return $this->caisses()->count();
    }

    public function getTotalPompes()
    {
        return $this->pompes()->count();
    }

    public function getTotalCuves()
    {
        return $this->cuves()->count();
    }

    public function getTotalUtilisateurs()
    {
        return $this->users()->count();
    }

    public function getSoldeTotal()
    {
        return $this->caisses()->sum('solde_actuel');
    }
}

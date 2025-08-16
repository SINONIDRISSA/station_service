<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToStation;

class Client extends Model
{
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'nom',
        'prenom',
        'raison_sociale',
        'type',
        'telephone',
        'email',
        'adresse',
        'numero_contribuable',
        'credit_limite',
        'solde_compte',
        'actif',
        'observations',
        'station_id',
    ];

    protected $casts = [
        'credit_limite' => 'decimal:2',
        'solde_compte' => 'decimal:2',
        'actif' => 'boolean',
    ];

    // Relations
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    // Accesseurs
    public function getNomCompletAttribute(): string
    {
        if ($this->type === 'entreprise') {
            return $this->raison_sociale;
        }

        return trim($this->prenom . ' ' . $this->nom);
    }

    public function getSoldeRestantAttribute(): float
    {
        return $this->credit_limite - $this->solde_compte;
    }

    // Méthodes métier
    public function peutAcheterACredit(float $montant): bool
    {
        return $this->actif && ($this->solde_compte + $montant) <= $this->credit_limite;
    }

    public function ajouterCredit(float $montant, string $description = ''): void
    {
        $this->increment('solde_compte', $montant);

        // Log de l'opération si nécessaire
    }

    public function payerCredit(float $montant): void
    {
        $this->decrement('solde_compte', $montant);
    }

    // Scopes
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    public function scopeEntreprises($query)
    {
        return $query->where('type', 'entreprise');
    }

    public function scopeParticuliers($query)
    {
        return $query->where('type', 'particulier');
    }

    public function scopeAvecCredit($query)
    {
        return $query->where('credit_limite', '>', 0);
    }
}

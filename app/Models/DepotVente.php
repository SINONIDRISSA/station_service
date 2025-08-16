<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepotVente extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'depot_ventes';

    protected $fillable = [
        'depot_bancaire_id',
        'vente_id',
        'montant_inclus',
        'observations',
    ];

    protected $casts = [
        'montant_inclus' => 'decimal:2',
    ];

    // Relations
    public function depotBancaire(): BelongsTo
    {
        return $this->belongsTo(DepotBancaire::class);
    }

    public function vente(): BelongsTo
    {
        return $this->belongsTo(Vente::class);
    }

    // Méthodes utilitaires
    public function getMontantOriginalAttribute()
    {
        return $this->vente?->montant_total ?? 0;
    }

    public function getEcartMontantAttribute()
    {
        return $this->montant_inclus - $this->getMontantOriginalAttribute();
    }

    public function hasEcart()
    {
        return abs($this->getEcartMontantAttribute()) > 0.01; // Tolérance de 1 centime
    }

    // Scopes
    public function scopeParDepot($query, $depotId)
    {
        return $query->where('depot_bancaire_id', $depotId);
    }

    public function scopeAvecEcarts($query)
    {
        return $query->whereRaw('ABS(montant_inclus - (SELECT montant_total FROM ventes WHERE id = depot_ventes.vente_id)) > 0.01');
    }
}

<?php

namespace App\Models;

use App\Models\User;
use App\Models\Produit;
use App\Traits\BelongsToStation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Cuve extends Model
{
    /** @use HasFactory<\Database\Factories\CuveFactory> */
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'user_id',
        'produit_id',
        'nom',
        'numero',
        'capacite',
        'quantiteAlerte',
        'quantiteNiveauActuel',
        'quantiteDerniereMesure',
        'actif',
    ];

    //Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function pompes()
    {
        return $this->belongsToMany(Pompe::class, 'cuve_pompe', 'cuve_id', 'pompe_id');
    }

    /**
     * Met à jour le stock du produit associé en fonction des cuves
     */
    public function updateStockProduit(): void
    {
        if ($this->produit) {
            $stockTotal = $this->produit->cuves()->sum('quantiteNiveauActuel');
            $this->produit->update(['stockActuel' => $stockTotal]);
        }
    }

    /**
     * Ajoute du stock dans la cuve et met à jour le produit
     */
    public function ajouterStock(float $quantite): void
    {
        $this->quantiteNiveauActuel += $quantite;
        $this->save();
        $this->updateStockProduit();
    }

    /**
     * Retire du stock de la cuve et met à jour le produit
     */
    public function retirerStock(float $quantite): bool
    {
        if ($this->quantiteNiveauActuel >= $quantite) {
            $this->quantiteNiveauActuel -= $quantite;
            $this->save();
            $this->updateStockProduit();
            return true;
        }
        return false;
    }

    /**
     * Vérifie si la cuve est en alerte
     */
    public function isEnAlerte(): bool
    {
        return $this->quantiteNiveauActuel <= $this->quantiteAlerte;
    }

    /**
     * Retourne le pourcentage de remplissage
     */
    public function getPourcentageRemplissage(): float
    {
        if ($this->capacite <= 0) {
            return 0;
        }
        return ($this->quantiteNiveauActuel / $this->capacite) * 100;
    }
}

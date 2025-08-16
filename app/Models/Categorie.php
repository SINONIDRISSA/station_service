<?php

namespace App\Models;

use App\Models\User;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Categorie extends Model
{
    /** @use HasFactory<\Database\Factories\CategorieFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'nom',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    // Types de catégories prédéfinies
    const CARBURANT = 'Carburant';
    const LUBRIFIANT = 'Lubrifiant';
    const ACCESSOIRE = 'Accessoire';
    const AUTRE = 'Autre';

    public static function getTypesPredefinis(): array
    {
        return [
            self::CARBURANT => 'Carburant',
            self::LUBRIFIANT => 'Lubrifiant',
            self::ACCESSOIRE => 'Accessoire',
            self::AUTRE => 'Autre',
        ];
    }

    /**
     * Vérifie si c'est une catégorie carburant
     */
    public function isCarburant(): bool
    {
        return stripos($this->nom, 'carburant') !== false;
    }

    //  Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }

    /**
     * Scope pour les catégories actives
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour les catégories carburant
     */
    public function scopeCarburant($query)
    {
        return $query->where('nom', 'LIKE', '%carburant%');
    }
}

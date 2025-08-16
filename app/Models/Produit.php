<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Produit extends Model
{
    /** @use HasFactory<\Database\Factories\ProduitFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'categorie_id',
        'nom',
        'code',
        'image',
        'type',
        'prixUnitaire',
        'prixAchat',
        'prixVente',
        'stockMinimum',
        'margePourcentage',
        'stockMaximum',
        'stockActuel',
        'actif',
    ];

    protected $casts = [
        'prixUnitaire' => 'decimal:2',
        'prixAchat' => 'decimal:2',
        'prixVente' => 'decimal:2',
        'stockMinimum' => 'decimal:2',
        'stockMaximum' => 'decimal:2',
        'stockActuel' => 'decimal:2',
        'margePourcentage' => 'decimal:2',
        'actif' => 'boolean',
    ];

    // Types de produits
    const TYPE_CARBURANT = 'carburant';
    const TYPE_LUBRIFIANT = 'lubrifiant';
    const TYPE_ACCESSOIRE = 'accessoire';
    const TYPE_AUTRE = 'autre';

    public static function getTypes(): array
    {
        return [
            self::TYPE_CARBURANT => 'Carburant',
            self::TYPE_LUBRIFIANT => 'Lubrifiant',
            self::TYPE_ACCESSOIRE => 'Accessoire',
            self::TYPE_AUTRE => 'Autre',
        ];
    }

    /**
     * Vérifie si le produit est un carburant
     */
    public function isCarburant(): bool
    {
        return $this->type === self::TYPE_CARBURANT ||
               (optional($this->categorie)->nom &&
                stripos($this->categorie->nom, 'carburant') !== false);
    }

    /**
     * Calcule le prix de vente avec la marge
     */
    public function calculerPrixVente(): float
    {
        if ($this->prixAchat && $this->margePourcentage) {
            return $this->prixAchat * (1 + ($this->margePourcentage / 100));
        }
        return $this->prixVente ?? 0;
    }

    /**
     * Retourne l'unité de mesure selon le type
     */
    public function getUniteAttribute(): string
    {
        return $this->isCarburant() ? 'Litre' : 'Unité';
    }


    /**
     * Un produit appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un produit appartient à une catégorie.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    /**
     * Un produit peut avoir plusieurs lignes de commandes/livraisons.
     */
    public function fournisseurLivraisonProduits()
    {
        return $this->hasMany(FournisseurLivraisonProduitReglement::class, 'produit_id');
    }

    public function cuves()
    {
        return $this->hasMany(Cuve::class, 'produit_id');
    }

    /**
     * Scope pour les produits actifs
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour les carburants
     */
    public function scopeCarburants($query)
    {
        return $query->where('type', self::TYPE_CARBURANT);
    }

    /**
     * Scope pour les produits en stock faible
     */
    public function scopeStockFaible($query)
    {
        return $query->whereRaw('stockActuel <= stockMinimum');
    }

    /**
     * Vérifie si le stock est faible
     */
    public function hasStockFaible(): bool
    {
        return $this->stockActuel <= $this->stockMinimum;
    }

    /**
     * Retourne le pourcentage de stock restant
     */
    public function getStockPourcentage(): float
    {
        if ($this->stockMaximum <= 0) {
            return 0;
        }
        return ($this->stockActuel / $this->stockMaximum) * 100;
    }

    /**
     * Ajoute du stock
     */
    public function ajouterStock(float $quantite): void
    {
        $this->stockActuel += $quantite;
        $this->save();
    }

    /**
     * Retire du stock
     */
    public function retirerStock(float $quantite): bool
    {
        if ($this->stockActuel >= $quantite) {
            $this->stockActuel -= $quantite;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Synchronise le stock du produit avec ses cuves
     */
    public function synchroniserStockAvecCuves(): void
    {
        $stockTotal = $this->cuves()->sum('quantiteNiveauActuel');
        $this->update(['stockActuel' => $stockTotal]);
    }

    /**
     * Ajoute du stock dans une cuve spécifique
     */
    public function ajouterStockDansCuve(string $cuveId, float $quantite): bool
    {
        $cuve = $this->cuves()->find($cuveId);
        if ($cuve) {
            $cuve->ajouterStock($quantite);
            return true;
        }
        return false;
    }

    /**
     * Retire du stock d'une cuve spécifique
     */
    public function retirerStockDeCuve(string $cuveId, float $quantite): bool
    {
        $cuve = $this->cuves()->find($cuveId);
        if ($cuve) {
            return $cuve->retirerStock($quantite);
        }
        return false;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldProduit extends Model
{
    /** @use HasFactory<\Database\Factories\ProduitFactory> */
    use HasFactory;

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
        'actif',
    ];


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
        return $this->belongsTo(Categorie::class,'categorie_id');
    }

    /**
     * Un produit peut avoir plusieurs lignes de commandes/livraisons.
     */
    public function fournisseurLivraisonProduits()
    {
        return $this->hasMany(FournisseurLivraisonProduitReglement::class, 'produit_id');
    }

    public function cuves(){
        return $this->hasMany(Cuve::class,'cuve_id');
    }


}

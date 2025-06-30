<?php

namespace App\Models;

use App\Models\FournisseurLivraisonProduitReglement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    /** @use HasFactory<\Database\Factories\FournisseurFactory> */
    use HasFactory;

     protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'raisonsociale',
        'adresse',
        'telephone',
        'image',
        'actif',
    ];

    /**
     * Un fournisseur appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un fournisseur peut avoir plusieurs lignes fournisseur-livraison-produit.
     */
    public function fournisseurLivraisonProduits()
    {
        return $this->hasMany(FournisseurLivraisonProduitReglement::class, 'fournisseur_id');
    }
}

<?php

namespace App\Models;

use App\Models\FournisseurLivraisonProduitReglement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Livraison extends Model
{
    /** @use HasFactory<\Database\Factories\LivraisonFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'bonDeLivraison',
        'bonDeReception',
        'numeroCommande',
    ];

    /**
     * Une livraison appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une livraison peut concerner plusieurs lignes fournisseur-livraison-produit.
     */
    public function fournisseurLivraisonProduits()
    {
        return $this->hasMany(FournisseurLivraisonProduitReglement::class, 'livraison_id');
    }

}

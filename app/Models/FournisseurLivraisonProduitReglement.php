<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FournisseurLivraisonProduitReglement extends Model
{
    use HasUuids;

    protected $table = 'fournisseur_livraison_produit_reglment';

    protected $fillable = [
        'user_id',
        'fournisseur_id',
        'produit_id',
        'livraison_id',
        'reglement_id',
        'dateCommande',
        'quantiteCommande',
        'quantiteLivraison',
        'dateLivraison',
        'PrixLivraison',
        'etatCommande',
        'etatLivraison',
        'etatResolu',
        'numeroCommande',
        'bonDeCommande',
        'actif',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function livraison()
    {
        return $this->belongsTo(Livraison::class, 'livraison_id');
    }

    public function reglement()
    {
        return $this->belongsTo(Reglement::class, 'reglement_id');
    }
}

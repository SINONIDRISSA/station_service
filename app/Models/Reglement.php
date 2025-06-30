<?php

namespace App\Models;

use App\Models\User;
use App\Models\BanqueBeneficiareDepenseReglement;
use App\Models\Banque;
use App\Models\FournisseurLivraisonProduitReglement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reglement extends Model
{
    /** @use HasFactory<\Database\Factories\ReglementFactory> */
    use HasFactory;
    protected  $fillable = [
        'user_id',
        'montantTotal',
        'montantDefinitif',
        'montantLivraison',
        'preuve',
        'nature',
        'remise',
        'actif'
    ];

      /**
     * Un règlement appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function banques()
    {
        return $this->belongsToMany(Banque::class);
    }

    /**
     * Un règlement peut concerner plusieurs lignes fournisseur-livraison-produit.
     */
    public function fournisseurLivraisonProduits()
    {
        return $this->hasMany(FournisseurLivraisonProduitReglement::class, 'reglement_id');
    }

    public function transactions()
    {
        return $this->hasMany(BanqueBeneficiareDepenseReglement::class, 'reglement_id');
    }


}

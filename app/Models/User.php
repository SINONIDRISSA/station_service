<?php

namespace App\Models;

use App\Models\Role;
use App\Models\Banque;
use App\Models\Beneficiaire;
use App\Models\Categorie;
use App\Models\Cuve;
use App\Models\Depense;
use App\Models\Equipe;
use App\Models\Fournisseur;
use App\Models\Livraison;
use App\Models\ModeDePaiement;
use App\Models\Pompe;
use App\Models\Produit;
use App\Models\Reglement;
use App\Models\Secteur;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'firstname',
        'telephone',
        'sexe',
        'birthdate',
        'image',
        'online',
        'actif',
        'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function banques()
    {
        return $this->hasMany(Banque::class);
    }

    public function beneficiaires()
    {
        return $this->hasMany(Beneficiaire::class);
    }

    public function categories()
    {
        return $this->hasMany(Categorie::class);
    }

    public function cuves()
    {
        return $this->hasMany(Cuve::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    public function equipes()
    {
        return $this->hasMany(Equipe::class);
    }

    public function fournisseurs()
    {
        return $this->hasMany(Fournisseur::class);
    }

    public function livraisons()
    {
        return $this->hasMany(Livraison::class);
    }

    public function modeDePaiements()
    {
        return $this->hasMany(ModeDePaiement::class);
    }

    public function pompes()
    {
        return $this->hasMany(Pompe::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    public function reglements()
    {
        return $this->hasMany(Reglement::class);
    }

    public function secteurs(){
        return $this->belongsTo(Secteur::class,'creatore_user_id');
    }

    public function secteur(){
        return $this->belongsTo(Secteur::class,'secteur_id');
    }
}

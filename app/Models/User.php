<?php

namespace App\Models;

use App\Models\Role;
use App\Models\RoleUser;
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
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            // Si user_creator_id n'est pas défini, utiliser l'utilisateur connecté ou 1 par défaut
            if (empty($user->user_creator_id)) {
                $authUser = Auth::user();
                $user->user_creator_id = $authUser ? $authUser->id : '1';
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_creator_id',
        'secteur_id',
        'station_id',
        'name',
        'email',
        'firstname',
        'telephone',
        'sexe',
        'birthdate',
        'image',
        'online',
        'actif',
        'type_utilisateur',
        'equipe_id',
        'numero_pompiste',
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

    // Relations
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id')
            ->using(RoleUser::class)
            ->withTimestamps();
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

    /**
     * Détermine si l'utilisateur peut accéder au panel Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Les pompistes n'ont pas accès au panel admin
        if ($this->isPompiste()) {
            return false;
        }

        // Vérifier si l'utilisateur est actif
        if ($this->actif !== '1') {
            return false;
        }

        // Rôles autorisés à accéder au panel admin
        $allowedRoles = ['superadmin', 'administrateur', 'gerant', 'comptable', 'partenaire'];

        // Utiliser une requête directe pour éviter les problèmes de récursion
        return DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $this->id)
            ->whereIn('roles.name', $allowedRoles)
            ->exists();
    }

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    public function hasRole(string $roleName): bool
    {
        // Utiliser une requête directe pour éviter les problèmes de récursion
        return DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $this->id)
            ->where('roles.name', $roleName)
            ->exists();
    }

    /**
     * Vérifier si l'utilisateur a l'un des rôles spécifiés
     */
    public function hasAnyRole(array $roleNames): bool
    {
        // Utiliser une requête directe pour éviter les problèmes de récursion
        return DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $this->id)
            ->whereIn('roles.name', $roleNames)
            ->exists();
    }

    // Relations pour pompistes
    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function indexPompes()
    {
        return $this->hasMany(IndexPompe::class, 'pompiste_id');
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class, 'pompiste_id');
    }

    public function ventesValidees()
    {
        return $this->hasMany(Vente::class, 'validee_par');
    }

    // Scopes pour types d'utilisateurs
    public function scopePompistes($query)
    {
        return $query->where('type_utilisateur', 'pompiste');
    }

    public function scopeGerants($query)
    {
        return $query->where('type_utilisateur', 'gerant');
    }

    public function scopeAdmins($query)
    {
        return $query->where('type_utilisateur', 'admin');
    }

    // Méthodes utilitaires
    public function isPompiste()
    {
        return $this->type_utilisateur === 'pompiste';
    }

    public function isGerant()
    {
        return $this->type_utilisateur === 'gerant';
    }

    public function isAdmin()
    {
        return $this->type_utilisateur === 'admin';
    }
}

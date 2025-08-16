<?php

namespace App\Models;

use App\Models\BanqueBeneficiareDepenseReglement;
use App\Models\Reglement;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banque extends Model
{
    /** @use HasFactory<\Database\Factories\BanqueFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'nom',
        'adresse',
        'telephone',
        'boitePostale',
        'rib',
        'soldeInitial'
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function reglements()
    {
        return $this->belongsToMany(Reglement::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

     public function transactions()
    {
        return $this->hasMany(BanqueBeneficiareDepenseReglement::class, 'banque_id');
    }
}

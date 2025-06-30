<?php

namespace App\Models;

use App\Models\BanqueBeneficiareDepenseReglement;
use App\Models\User;
use App\Models\Depense;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiaire extends Model
{
    /** @use HasFactory<\Database\Factories\BeneficiaireFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'raisonSociale',
        'telephone',
        'adresse',
        'actif'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class, 'beneficiere_id');
    }

    public function transactions()
    {
        return $this->hasMany(BanqueBeneficiareDepenseReglement::class, 'beneficiere_id');
    }

}

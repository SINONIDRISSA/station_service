<?php

namespace App\Models;

use App\Models\BanqueBeneficiareDepenseReglement;
use App\Models\User;
use App\Models\Banque;
use App\Models\Beneficiaire;
use App\Models\reglement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    /** @use HasFactory<\Database\Factories\DepenseFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'libelle',
        'actif'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function banque()
    {
        return $this->belongsTo(Banque::class, 'banque_id');
    }

    public function beneficiaire()
    {
        return $this->belongsTo(Beneficiaire::class, 'beneficiere_id');
    }

    public function reglement()
    {
        return $this->belongsTo(Reglement::class, 'reglement_id');
    }

     public function transactions()
    {
        return $this->hasMany(BanqueBeneficiareDepenseReglement::class);
    }
}

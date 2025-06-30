<?php

namespace App\Models;
use App\Models\User;
use App\Models\Banque;
use App\Models\Reglement;
use App\Models\Beneficiaire;
use App\Models\Depense;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BanqueBeneficiareDepenseReglement extends Model
{
    use HasFactory;

    protected $table = 'banque_beneficiare_depense_reglement';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'depense_id',
        'banque_id',
        'beneficiere_id',
        'reglement_id',
        'dateDepense',
        'dateDeSaisie',
        'numeroFacture',
        'justificatifUrl',
        'montant',
        'actif',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function depense()
    {
        return $this->belongsTo(Depense::class);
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
}

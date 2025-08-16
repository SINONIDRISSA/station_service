<?php

namespace App\Models;
use App\Models\User;
use App\Models\Cuve;
use App\Models\Equipe;
use App\Models\Pompe;
use App\Models\ModeDePaiement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AffecterCuvePompeModeDePaiment extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'affecter_cuve_pompe_mode_de_paiment';

    protected $fillable = [
        'user_id',
        'cuve_id',
        'pompe_id',
        'equipe_id',
        'mode_de_paiement_id',
        'affecter_id',
        'dateBranchement',
        'prixVenteCourant',
        'prix_subvention_etat',
        'dateFinSubventionEtat',
        'quantiteTotaleVendue',
        'index_debut',
        'index_fin',
    ];

    protected $casts = [
        'dateBranchement' => 'date',
        'dateFinSubventionEtat' => 'date',
        'prixVenteCourant' => 'decimal:2',
        'prix_subvention_etat' => 'decimal:2',
        'quantiteTotaleVendue' => 'decimal:3',
        'index_debut' => 'decimal:3',
        'index_fin' => 'decimal:3',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cuve()
    {
        return $this->belongsTo(Cuve::class);
    }

    public function pompe()
    {
        return $this->belongsTo(Pompe::class);
    }

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function modeDePaiment()
    {
        return $this->belongsTo(ModeDePaiement::class, 'mode_de_paiement_id');
    }
}

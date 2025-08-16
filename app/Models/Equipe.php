<?php

namespace App\Models;

use App\Models\User;
use App\Models\Pompe;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Equipe extends Model
{
    /** @use HasFactory<\Database\Factories\EquipeFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'nom',
        'chef_equipe_id',
        'description',
        'heure_debut',
        'heure_fin',
        'pause_debut',
        'pause_fin',
        'jours_travail',
        'actif',
    ];

    protected $casts = [
        'jours_travail' => 'json',
    ];

    //Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chefEquipe()
    {
        return $this->belongsTo(User::class, 'chef_equipe_id');
    }

    public function pompes()
    {
        return $this->belongsToMany(Pompe::class, 'equipe_pompe_pompiste', 'equipe_id', 'pompe_id');
    }

    public function pompistes()
    {
        return $this->belongsToMany(User::class, 'equipe_pompe_pompiste', 'equipe_id', 'user_id');
    }
}

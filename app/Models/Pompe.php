<?php

namespace App\Models;

use App\Models\User;
use App\Models\Cuve;
use App\Models\Equipe;
use App\Traits\BelongsToStation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Pompe extends Model
{
    /** @use HasFactory<\Database\Factories\PompeFactory> */
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'user_id',
        'nom',
        'numero',
        'indexDebut',
        'indexActuel',
        'position',
        'debitMaximal',
        'statut',
        'derniere_maintenance',
    ];

    protected $casts = [
        'derniere_maintenance' => 'datetime',
        'indexDebut' => 'decimal:3',
        'indexActuel' => 'decimal:3',
        'debitMaximal' => 'decimal:3',
    ];

    //Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cuves()
    {
        return $this->belongsToMany(Cuve::class, 'cuve_pompe', 'pompe_id', 'cuve_id');
    }

    public function equipes()
    {
        return $this->belongsToMany(Equipe::class, 'equipe_pompe_pompiste', 'pompe_id', 'equipe_id');
    }
}

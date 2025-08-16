<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ModeDePaiement extends Model
{
    /** @use HasFactory<\Database\Factories\ModeDePaiementFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'modeDePaiement_nom',
        'modeDePaiement_type',
        'actif',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accesseur pour nom (pour la compatibilité)
    public function getNomAttribute()
    {
        return $this->modeDePaiement_nom;
    }
}

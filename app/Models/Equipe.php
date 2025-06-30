<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    /** @use HasFactory<\Database\Factories\EquipeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'heureDebut',
        'heureFin',
        'actif',
    ];

    //Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

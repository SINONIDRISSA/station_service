<?php

namespace App\Models;

use App\Models\User;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuve extends Model
{
    /** @use HasFactory<\Database\Factories\CuveFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produit_id',
        'nom',
        'numero',
        'capacite',
        'quantiteAlerte',
        'quantiteNiveauActuel',
        'quantiteDerniereMesure',
        'actif',
    ];

    //Relations

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}

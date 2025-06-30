<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secteur extends Model
{
    /** @use HasFactory<\Database\Factories\SecteurFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'actif'
    ];

    public function users(){
        return $this->belon(User::class,'secteur_id');
    }
    public function user(){
        return $this->hasMany(User::class,'creatore_user_id');
    }
}

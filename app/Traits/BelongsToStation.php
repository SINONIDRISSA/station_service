<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait BelongsToStation
{
    protected static function bootBelongsToStation()
    {
        // Ajouter automatiquement la station lors de la création
        static::creating(function ($model) {
            if (!$model->station_id && Session::has('current_station_id')) {
                $model->station_id = Session::get('current_station_id');
            }
        });

        // Filtrer automatiquement par station selon le rôle
        static::addGlobalScope('station', function (Builder $builder) {
            $user = Auth::user();

            if (!$user) return;

            // Vérifier les rôles avec la méthode de base de données
            $userRoles = DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->where('role_user.user_id', $user->id)
                ->pluck('roles.name')
                ->toArray();

            // SUPERADMIN et ADMINISTRATEUR : accès à toutes les stations
            if (in_array('superadmin', $userRoles) || in_array('administrateur', $userRoles)) {
                return; // Pas de filtre
            }

            // COMPTABLE : accès à toutes les stations pour les données financières
            if (in_array('comptable', $userRoles)) {
                return; // Pas de filtre pour les données financières
            }

            // GERANT et PARTENAIRE : seulement leur station
            if ($user->station_id && Session::has('current_station_id')) {
                $builder->where('station_id', Session::get('current_station_id'));
            } elseif ($user->station_id) {
                $builder->where('station_id', $user->station_id);
            }
        });
    }

    public function station()
    {
        return $this->belongsTo(\App\Models\Station::class);
    }

    // Scope pour ignorer le filtre station (pour les admins)
    public function scopeAllStations(Builder $query)
    {
        return $query->withoutGlobalScope('station');
    }

    // Scope pour filtrer par station spécifique
    public function scopeForStation(Builder $query, $stationId)
    {
        return $query->withoutGlobalScope('station')->where('station_id', $stationId);
    }
}

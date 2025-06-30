<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les policies d'autorisation
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // ✅ Définition des Gates
        Gate::define('access-admin-panel', function ($user) {
            return in_array($user->role, ['admin', 'superadmin']);
        });

        Gate::define('is-superadmin', fn($user) => $user->role === 'superadmin');
        Gate::define('is-admin', fn($user) => $user->role === 'admin');
        Gate::define('is-gerant', fn($user) => $user->role === 'gerant');
    }
}

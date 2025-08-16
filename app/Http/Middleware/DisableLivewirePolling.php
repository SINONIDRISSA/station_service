<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DisableLivewirePolling
{
    public function handle(Request $request, Closure $next)
    {
        // Désactiver le polling sur les pages admin
        if ($request->is('admin/*')) {
            // Ajouter des headers pour empêcher le polling automatique
            $response = $next($request);

            if (method_exists($response, 'header')) {
                $response->header('X-Livewire-Polling', 'disabled');
                $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
            }

            return $response;
        }

        return $next($request);
    }
}

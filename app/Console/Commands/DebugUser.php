<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DebugUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'debug:user {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug un utilisateur spécifique';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Utilisateur avec l'email {$email} non trouvé !");
            return;
        }

        $this->info("=== INFORMATIONS UTILISATEUR ===");
        $this->info("ID: {$user->id}");
        $this->info("Name: {$user->name}");
        $this->info("Email: {$user->email}");
        $this->info("Actif: {$user->actif}");
        $this->info("Online: {$user->online}");

        $this->info("\n=== RÔLES ===");
        $roles = $user->roles()->get();
        if ($roles->count() > 0) {
            foreach ($roles as $role) {
                $this->info("- {$role->name} (actif: {$role->actif})");
            }
        } else {
            $this->error("Aucun rôle trouvé !");
        }

        $this->info("\n=== SECTEUR ===");
        $secteur = $user->secteur;
        if ($secteur) {
            $this->info("Secteur: {$secteur->nom} (actif: {$secteur->actif})");
        } else {
            $this->error("Aucun secteur trouvé !");
        }

        $this->info("\n=== TEST ACCÈS FILAMENT ===");
        try {
            $canAccess = $user->roles()->where('name', 'superadmin')->exists();
            $this->info("A le rôle superadmin: " . ($canAccess ? "OUI" : "NON"));
        } catch (\Exception $e) {
            $this->error("Erreur lors du test d'accès: " . $e->getMessage());
        }
    }
}

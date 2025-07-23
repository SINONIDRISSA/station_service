<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Role;
use App\Models\Secteur;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateUserWithRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create {--role=} {--email=} {--password=} {--name=} {--firstname=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un utilisateur avec un rôle spécifique';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Demander les informations si elles ne sont pas fournies
        $role = $this->option('role') ?: $this->choice('Quel rôle pour cet utilisateur ?', [
            'superadmin' => 'Super Administrateur',
            'administrateur' => 'Administrateur', 
            'gerant' => 'Gérant',
            'comptable' => 'Comptable',
            'partenaire' => 'Partenaire'
        ]);

        $email = $this->option('email') ?: $this->ask('Email de l\'utilisateur');
        $password = $this->option('password') ?: $this->secret('Mot de passe');
        $name = $this->option('name') ?: $this->ask('Nom de famille');
        $firstname = $this->option('firstname') ?: $this->ask('Prénom');

        // Vérifier si l'email existe déjà
        if (User::where('email', $email)->exists()) {
            $this->error('Un utilisateur avec cet email existe déjà !');
            return;
        }

        // Récupérer le rôle
        $roleModel = Role::where('name', $role)->first();
        if (!$roleModel) {
            $this->error("Le rôle '{$role}' n'existe pas !");
            return;
        }

        // Récupérer un secteur (le premier disponible)
        $secteur = Secteur::first();
        if (!$secteur) {
            $this->error('Aucun secteur disponible ! Créez d\'abord un secteur.');
            return;
        }

        try {
            // Créer l'utilisateur
            $user = User::create([
                'user_creator_id' => '1',
                'secteur_id' => $secteur->id,
                'name' => $name,
                'firstname' => $firstname,
                'email' => $email,
                'telephone' => '00000000',
                'sexe' => 'masculin',
                'online' => 'oui',
                'actif' => '1',
                'password' => Hash::make($password)
            ]);

            // Attacher le rôle
            DB::table('role_user')->insert([
                'id' => Str::uuid(),
                'user_id' => $user->id,
                'role_id' => $roleModel->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->info('✅ Utilisateur créé avec succès !');
            $this->info("👤 Nom: {$name} {$firstname}");
            $this->info("📧 Email: {$email}");
            $this->info("🔑 Mot de passe: {$password}");
            $this->info("👔 Rôle: {$roleModel->name}");
            $this->info("🏢 Secteur: {$secteur->nom}");

        } catch (\Exception $e) {
            $this->error('Erreur lors de la création de l\'utilisateur: ' . $e->getMessage());
        }
    }
}

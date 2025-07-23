<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Role;
use App\Models\Secteur;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=admin@admin.com} {--password=admin123}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un utilisateur administrateur';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');

        // Créer un secteur par défaut s'il n'existe pas
        $secteur = Secteur::first();
        if (!$secteur) {
            $secteur = Secteur::create([
                'id' => Str::uuid(),
                'creatore_user_id' => '1',
                'nom' => 'Administration',
                'actif' => 'actif'
            ]);
            $this->info('Secteur créé avec succès !');
        }

        // Créer le rôle superadmin s'il n'existe pas
        $role = Role::where('name', 'superadmin')->first();
        if (!$role) {
            $role = Role::create([
                'name' => 'superadmin',
                'actif' => 'actif'
            ]);
            $this->info('Rôle superadmin créé avec succès !');
        }

        // Vérifier si l'utilisateur existe déjà
        if (User::where('email', $email)->exists()) {
            $this->error('Un utilisateur avec cet email existe déjà !');
            return;
        }

        // Créer l'utilisateur admin
        $user = User::create([
            'id' => Str::uuid(),
            'user_creator_id' => '1',
            'secteur_id' => $secteur->id,
            'name' => 'ADMIN',
            'firstname' => 'Super',
            'email' => $email,
            'telephone' => '00000000',
            'sexe' => 'masculin',
            'online' => 'oui',
            'actif' => '1',
            'password' => Hash::make($password)
        ]);

        // Attacher le rôle à l'utilisateur
        DB::table('role_user')->insert([
            'id' => Str::uuid(),
            'user_id' => $user->id,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->info('Utilisateur administrateur créé avec succès !');
        $this->info("Email: {$email}");
        $this->info("Mot de passe: {$password}");
    }
}

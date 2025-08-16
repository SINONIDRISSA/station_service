<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->delete();
        DB::table('role_user')->delete();

        // D'abord, créer un secteur temporaire pour pouvoir créer le premier utilisateur
        $secteurAdmin = \App\Models\Secteur::create([
            'creatore_user_id' => '00000000-0000-0000-0000-000000000000', // UUID temporaire
            'nom' => 'Administration',
            'actif' => 'actif'
        ]);

        $superadmin = User::create([
            'user_creator_id' => null, // Premier utilisateur
            'secteur_id' => $secteurAdmin->id,
            'name' => 'SUPERADMIN',
            'firstname' => 'Superadmin',
            'birthdate' => null,
            'telephone' => '56565656',
            'image' => null,
            'sexe' => 'masculin',
            'online' => 'oui',
            'email' => 'superadmin@superadmin.com',
            'actif' => '1',
            'password' => Hash::make('password')
        ]);

        // Maintenant on peut mettre à jour le secteur avec le bon créateur
        $secteurAdmin->update(['creatore_user_id' => $superadmin->id]);

        $gerant = User::create([
            'user_creator_id' => $superadmin->id,
            'secteur_id' => $secteurAdmin->id,
            'name' => 'KABORE',
            'firstname' => 'Augustine',
            'birthdate' => null,
            'telephone' => '23524163',
            'image' => null,
            'sexe' => 'feminin',
            'online' => 'non',
            'email' => 'kabore@kabore.com',
            'actif' => '1',
            'password' => Hash::make('password')
        ]);

        // Utilisateur admin pour les tests des nouvelles fonctionnalités
        $admin = User::create([
            'user_creator_id' => $superadmin->id,
            'secteur_id' => $secteurAdmin->id,
            'name' => 'ADMIN',
            'firstname' => 'Administrator',
            'birthdate' => null,
            'telephone' => '76543210',
            'image' => null,
            'sexe' => 'masculin',
            'online' => 'oui',
            'email' => 'admin@yerbatop.com',
            'actif' => '1',
            'password' => Hash::make('password')
        ]);

        $adminSuperRole = Role::where('name','superadmin')->first();
        $gerantRole = Role::where('name','gerant')->first();
        $administrateurRole = Role::where('name','administrateur')->first();

        $superadmin->roles()->attach($adminSuperRole);
        $gerant->roles()->attach($gerantRole);

        // Assigner le rôle administrateur au nouvel utilisateur admin
        if ($administrateurRole) {
            $admin->roles()->attach($administrateurRole);
        } else {
            // Si le rôle administrateur n'existe pas, utiliser superadmin
            $admin->roles()->attach($adminSuperRole);
        }
    }
}

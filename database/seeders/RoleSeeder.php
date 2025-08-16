<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::query()->delete();

        Role::create([
            'name' => 'superadmin',
            'description' => 'Compte super administrateur',
            'actif' => 'actif'
        ]);

        Role::create([
            'name' => 'administrateur',
            'description' => 'Compte administrateur',
            'actif' => 'actif'
        ]);

        Role::create([
            'name' => 'gestionnaire',
            'description' => 'Compte gestionnaire',
            'actif' => 'actif'
        ]);

        Role::create([
            'name' => 'operateur',
            'description' => 'Compte opérateur',
            'actif' => 'actif'
        ]);

        Role::create([
            'name' => 'gerant',
            'description' => 'Compte gérant',
            'actif' => 'actif'
        ]);

        $this->command->info('✅ Rôles créés avec succès !');
    }
}

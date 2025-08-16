<?php

namespace Database\Seeders;

use App\Models\Secteur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SecteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ne pas supprimer les secteurs existants, juste ajouter d'autres
        $adminUser = \App\Models\User::where('email', 'admin@yerbatop.com')->first();
        $userId = $adminUser ? $adminUser->id : \App\Models\User::first()->id;

        // Vérifier si les secteurs existent déjà
        if (\App\Models\Secteur::where('nom', 'Nagrin')->doesntExist()) {
            Secteur::create([
                'creatore_user_id' => $userId,
                'nom' => 'Nagrin',
                'actif' => 'actif'
            ]);
        }

        if (\App\Models\Secteur::where('nom', 'SIAO')->doesntExist()) {
            Secteur::create([
                'creatore_user_id' => $userId,
                'nom' => 'SIAO',
                'actif' => 'actif'
            ]);
        }

        if (\App\Models\Secteur::where('nom', 'Approvisionnement')->doesntExist()) {
            Secteur::create([
                'creatore_user_id' => $userId,
                'nom' => 'Approvisionnement',
                'actif' => 'actif'
            ]);
        }

        if (\App\Models\Secteur::where('nom', 'Finance')->doesntExist()) {
            Secteur::create([
                'creatore_user_id' => $userId,
                'nom' => 'Finance',
                'actif' => 'actif'
            ]);
        }

        $this->command->info('✅ Secteurs supplémentaires créés avec succès !');
    }
}

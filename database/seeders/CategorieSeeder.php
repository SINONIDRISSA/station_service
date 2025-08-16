<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            $this->command->error('Aucun utilisateur trouvé. Veuillez créer un utilisateur d\'abord.');
            return;
        }

        $categories = [
            [
                'nom' => 'Carburant',
                'actif' => true,
                'user_id' => $user->id,
            ],
            [
                'nom' => 'Lubrifiant',
                'actif' => true,
                'user_id' => $user->id,
            ],
            [
                'nom' => 'Accessoire',
                'actif' => true,
                'user_id' => $user->id,
            ],
            [
                'nom' => 'Autre',
                'actif' => true,
                'user_id' => $user->id,
            ],
        ];

        foreach ($categories as $categoryData) {
            Categorie::firstOrCreate(
                ['nom' => $categoryData['nom']],
                $categoryData
            );
        }

        $this->command->info('Catégories créées avec succès!');
    }
}

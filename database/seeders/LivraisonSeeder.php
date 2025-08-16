<?php

namespace Database\Seeders;

use App\Models\Livraison;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LivraisonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer l'utilisateur admin
        $adminUser = User::where('email', 'admin@yerbatop.com')->first();
        $userId = $adminUser ? $adminUser->id : User::first()->id;

        // Livraisons de test
        $livraisons = [
            [
                'user_id' => $userId,
                'bonDeLivraison' => 'BL-2024-001',
                'bonDeReception' => 'BR-2024-001',
                'numeroCommande' => 'CMD-2024-001',
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(15),
            ],
            [
                'user_id' => $userId,
                'bonDeLivraison' => 'BL-2024-002',
                'bonDeReception' => 'BR-2024-002',
                'numeroCommande' => 'CMD-2024-002',
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(12),
            ],
            [
                'user_id' => $userId,
                'bonDeLivraison' => 'BL-2024-003',
                'bonDeReception' => 'BR-2024-003',
                'numeroCommande' => 'CMD-2024-003',
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(8),
            ],
            [
                'user_id' => $userId,
                'bonDeLivraison' => 'BL-2024-004',
                'bonDeReception' => 'BR-2024-004',
                'numeroCommande' => 'CMD-2024-004',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'user_id' => $userId,
                'bonDeLivraison' => 'BL-2024-005',
                'bonDeReception' => 'BR-2024-005',
                'numeroCommande' => 'CMD-2024-005',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
        ];

        // Insérer les livraisons
        foreach ($livraisons as $livraison) {
            Livraison::create($livraison);
        }

        // Créer des livraisons supplémentaires avec la factory
        Livraison::factory(20)->create(['user_id' => $userId]);

        $this->command->info('✅ Livraisons créées avec succès !');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BanqueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏦 Création des banques...');

        // Récupérer le premier utilisateur disponible
        $user = \App\Models\User::first();
        if (!$user) {
            $this->command->error('Aucun utilisateur trouvé. Créez des utilisateurs d\'abord.');
            return;
        }

        $banques = [
            [
                'user_id' => $user->id,
                'nom' => 'Banque Atlantique Sénégal',
                'adresse' => 'Avenue Léopold Sédar Senghor, Dakar',
                'telephone' => '+221 33 849 95 95',
                'boitePostale' => 'BP 3102 Dakar',
                'rib' => '10200123456789012345',
                'soldeInitial' => 0,
            ],
            [
                'user_id' => $user->id,
                'nom' => 'Ecobank Sénégal',
                'adresse' => 'Place de l\'Indépendance, Dakar',
                'telephone' => '+221 33 849 24 24',
                'boitePostale' => 'BP 9095 Dakar',
                'rib' => '14200987654321098765',
                'soldeInitial' => 0,
            ],
            [
                'user_id' => $user->id,
                'nom' => 'SGBS - Société Générale',
                'adresse' => 'Boulevard de la République, Dakar',
                'telephone' => '+221 33 839 51 00',
                'boitePostale' => 'BP 323 Dakar',
                'rib' => '11100555123456789012',
                'soldeInitial' => 0,
            ],
            [
                'user_id' => $user->id,
                'nom' => 'CBAO Attijariwafa Bank',
                'adresse' => 'Place de l\'Indépendance, Dakar',
                'telephone' => '+221 33 839 90 00',
                'boitePostale' => 'BP 129 Dakar',
                'rib' => '12100777888999000111',
                'soldeInitial' => 0,
            ],
            [
                'user_id' => $user->id,
                'nom' => 'BOA Sénégal',
                'adresse' => 'Avenue Pompidou, Dakar',
                'telephone' => '+221 33 859 05 05',
                'boitePostale' => 'BP 3151 Dakar',
                'rib' => '16200333444555666777',
                'soldeInitial' => 0,
            ],
        ];

        foreach ($banques as $banqueData) {
            $banque = \App\Models\Banque::create($banqueData);
            $this->command->line("  ✅ Banque créée: {$banque->nom}");
        }

        $this->command->info("✅ " . count($banques) . " banques créées avec succès !");
    }
}

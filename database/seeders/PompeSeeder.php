<?php

namespace Database\Seeders;

use App\Models\Pompe;
use App\Models\User;
use App\Models\Cuve;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PompeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer un utilisateur admin pour créer les pompes
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé. Veuillez d\'abord créer un utilisateur admin.');
            return;
        }

        // Récupérer les cuves pour les connections
        $cuveEssenceSuper1 = Cuve::where('numero', 'C-ESS-001')->first();
        $cuveEssenceSuper2 = Cuve::where('numero', 'C-ESS-002')->first();
        $cuveEssenceOrd = Cuve::where('numero', 'C-ORD-001')->first();
        $cuveGasoil1 = Cuve::where('numero', 'C-GAS-001')->first();
        $cuveGasoil2 = Cuve::where('numero', 'C-GAS-002')->first();

        // Pompes à créer
        $pompes = [
            // Zone 1 - Entrée principale
            [
                'nom' => 'Pompe Essence Super N°1',
                'numero' => 'P-ESS-001',
                'position' => 'Zone 1 - Entrée principale, côté gauche',
                'indexDebut' => 0.00,
                'indexActuel' => 12450.350,
                'debitMaximal' => 60.0, // L/min
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(15),
                'cuves' => [$cuveEssenceSuper1?->id, $cuveEssenceSuper2?->id], // Multi-cuve
            ],
            [
                'nom' => 'Pompe Essence Ordinaire N°1',
                'numero' => 'P-ORD-001',
                'position' => 'Zone 1 - Entrée principale, côté droit',
                'indexDebut' => 0.00,
                'indexActuel' => 8920.125,
                'debitMaximal' => 55.0,
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(20),
                'cuves' => [$cuveEssenceOrd?->id],
            ],

            // Zone 2 - Centre
            [
                'nom' => 'Pompe Gasoil N°1',
                'numero' => 'P-GAS-001',
                'position' => 'Zone 2 - Centre, îlot A',
                'indexDebut' => 0.00,
                'indexActuel' => 18750.680,
                'debitMaximal' => 80.0, // Plus rapide pour gasoil poids lourds
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(10),
                'cuves' => [$cuveGasoil1?->id],
            ],
            [
                'nom' => 'Pompe Gasoil N°2',
                'numero' => 'P-GAS-002',
                'position' => 'Zone 2 - Centre, îlot B',
                'indexDebut' => 0.00,
                'indexActuel' => 15320.945,
                'debitMaximal' => 80.0,
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(8),
                'cuves' => [$cuveGasoil2?->id],
            ],

            // Zone 3 - Sortie / poids lourds
            [
                'nom' => 'Pompe Gasoil Poids Lourds N°1',
                'numero' => 'P-GAS-PL-001',
                'position' => 'Zone 3 - Sortie, aire poids lourds',
                'indexDebut' => 0.00,
                'indexActuel' => 22140.220,
                'debitMaximal' => 120.0, // Débit rapide pour poids lourds
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(5),
                'cuves' => [$cuveGasoil1?->id, $cuveGasoil2?->id], // Multi-cuve
            ],

            // Zone 4 - Arrière
            [
                'nom' => 'Pompe Essence Super N°2',
                'numero' => 'P-ESS-002',
                'position' => 'Zone 4 - Arrière station, secours',
                'indexDebut' => 0.00,
                'indexActuel' => 5680.780,
                'debitMaximal' => 60.0,
                'statut' => 'active',
                'derniere_maintenance' => now()->subDays(12),
                'cuves' => [$cuveEssenceSuper2?->id],
            ],

            // Pompe en maintenance
            [
                'nom' => 'Pompe Essence N°3',
                'numero' => 'P-ESS-003',
                'position' => 'Zone 1 - En réparation',
                'indexDebut' => 0.00,
                'indexActuel' => 9850.440,
                'debitMaximal' => 55.0,
                'statut' => 'maintenance',
                'derniere_maintenance' => now()->subDays(35),
                'cuves' => [$cuveEssenceSuper1?->id], // Connectée à la cuve essence super
            ],
        ];

        foreach ($pompes as $pompeData) {
            $cuves = $pompeData['cuves'];
            unset($pompeData['cuves']);

            $pompe = Pompe::create([
                'user_id' => $admin->id,
                'nom' => $pompeData['nom'],
                'numero' => $pompeData['numero'],
                'position' => $pompeData['position'],
                'indexDebut' => $pompeData['indexDebut'],
                'indexActuel' => $pompeData['indexActuel'],
                'debitMaximal' => $pompeData['debitMaximal'],
                'statut' => $pompeData['statut'],
                'derniere_maintenance' => $pompeData['derniere_maintenance'],
            ]);

            // Attacher les cuves à la pompe via la relation many-to-many
            if (!empty($cuves)) {
                $pompe->cuves()->attach(array_filter($cuves));
            }
        }

        $this->command->info('✅ ' . count($pompes) . ' pompes créées avec succès !');
    }
}

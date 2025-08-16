<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Station;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            [
                'nom' => 'Station Ouagadougou Centre',
                'code' => 'OUG01',
                'adresse' => 'Avenue Kwame Nkrumah, Secteur 1, Ouagadougou',
                'telephone' => '+226 25 30 40 50',
                'email' => 'ouaga.centre@yerbatop.bf',
                'responsable_nom' => 'OUEDRAOGO Moussa',
                'responsable_telephone' => '+226 70 12 34 56',
                'configuration' => [
                    'devise' => 'XOF',
                    'langue' => 'fr',
                    'timezone' => 'Africa/Ouagadougou'
                ],
                'active' => true,
                'date_ouverture' => now()->subYears(3),
                'latitude' => 12.3714277,
                'longitude' => -1.5196603,
            ],
            [
                'nom' => 'Station Bobo-Dioulasso',
                'code' => 'BOBO01',
                'adresse' => 'Boulevard de la République, Secteur 5, Bobo-Dioulasso',
                'telephone' => '+226 20 97 15 25',
                'email' => 'bobo@yerbatop.bf',
                'responsable_nom' => 'TRAORE Aminata',
                'responsable_telephone' => '+226 70 98 76 54',
                'configuration' => [
                    'devise' => 'XOF',
                    'langue' => 'fr',
                    'timezone' => 'Africa/Ouagadougou'
                ],
                'active' => true,
                'date_ouverture' => now()->subYears(2),
                'latitude' => 11.1770145,
                'longitude' => -4.2982006,
            ],
            [
                'nom' => 'Station Koudougou',
                'code' => 'KOUD01',
                'adresse' => 'Route Nationale 1, Secteur 3, Koudougou',
                'telephone' => '+226 25 44 10 20',
                'email' => 'koudougou@yerbatop.bf',
                'responsable_nom' => 'KONE Ibrahim',
                'responsable_telephone' => '+226 70 55 44 33',
                'configuration' => [
                    'devise' => 'XOF',
                    'langue' => 'fr',
                    'timezone' => 'Africa/Ouagadougou'
                ],
                'active' => true,
                'date_ouverture' => now()->subYear(),
                'latitude' => 12.2589721,
                'longitude' => -2.3686668,
            ],
            [
                'nom' => 'Station Fada N\'Gourma',
                'code' => 'FADA01',
                'adresse' => 'Avenue de l\'Indépendance, Fada N\'Gourma',
                'telephone' => '+226 24 77 00 11',
                'email' => 'fada@yerbatop.bf',
                'responsable_nom' => 'SAWADOGO Salif',
                'responsable_telephone' => '+226 70 22 11 88',
                'configuration' => [
                    'devise' => 'XOF',
                    'langue' => 'fr',
                    'timezone' => 'Africa/Ouagadougou'
                ],
                'active' => true,
                'date_ouverture' => now()->subMonths(6),
                'latitude' => 12.0616644,
                'longitude' => 0.3584995,
            ]
        ];

        $this->command->info('Création des stations du Burkina Faso...');

        foreach ($stations as $stationData) {
            $station = Station::where('code', $stationData['code'])->first();

            if ($station) {
                $this->command->info("Station '{$stationData['nom']}' existe déjà.");
                continue;
            }

            Station::create($stationData);
            $this->command->info("✅ Station '{$stationData['nom']}' créée avec succès.");
        }

        $this->command->info("\n🇧🇫 Toutes les stations du Burkina Faso ont été créées !");
    }
}

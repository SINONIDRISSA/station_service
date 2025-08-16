<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Station;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏢 Création des clients spéciaux...');

        $station = Station::first();
        if (!$station) {
            $this->command->error('Aucune station trouvée');
            return;
        }

        // Clients entreprises avec crédit
        $entreprises = [
            [
                'nom' => 'MINISTÈRE',
                'raison_sociale' => 'Ministère des Transports',
                'type' => 'entreprise',
                'telephone' => '+226 25 30 60 60',
                'email' => 'transport@gouv.bf',
                'adresse' => 'Avenue de la Nation, Ouagadougou',
                'numero_contribuable' => '00000001A',
                'credit_limite' => 500000.00,
                'actif' => true,
                'observations' => 'Client gouvernemental - Facturation mensuelle',
            ],
            [
                'nom' => 'ONEA',
                'raison_sociale' => 'Office National de l\'Eau',
                'type' => 'entreprise',
                'telephone' => '+226 25 30 60 70',
                'email' => 'contact@onea.bf',
                'adresse' => 'Avenue Nelson Mandela, Ouagadougou',
                'numero_contribuable' => '00000004D',
                'credit_limite' => 300000.00,
                'actif' => true,
                'observations' => 'Maintenance réseau eau',
            ],
        ];

        // Clients particuliers VIP
        $particuliers = [
            [
                'nom' => 'OUEDRAOGO',
                'prenom' => 'Moussa',
                'type' => 'particulier',
                'telephone' => '+226 70 12 34 56',
                'credit_limite' => 50000.00,
                'actif' => true,
                'observations' => 'Client VIP - Entrepreneur',
            ],
        ];

        // Créer les clients entreprises
        foreach ($entreprises as $clientData) {
            $clientData['station_id'] = $station->id;
            Client::create($clientData);
            $this->command->info("  ✅ Entreprise: {$clientData['raison_sociale']}");
        }

        // Créer les clients particuliers
        foreach ($particuliers as $clientData) {
            $clientData['station_id'] = $station->id;
            Client::create($clientData);
            $this->command->info("  ✅ Particulier: {$clientData['prenom']} {$clientData['nom']}");
        }

        $this->command->info('✅ Clients spéciaux créés avec succès !');
    }
}

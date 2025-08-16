<?php

namespace Database\Seeders;

use App\Models\Cuve;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CuveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer un utilisateur admin pour créer les cuves
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé. Veuillez d\'abord créer un utilisateur admin.');
            return;
        }

        // Récupérer les carburants disponibles
        $essenceSuper = Produit::where('code', 'ESS-SUPER')->first();
        $essenceOrdinaire = Produit::where('code', 'ESS-ORD')->first();
        $gasoil = Produit::where('code', 'GASOIL')->first();

        if (!$essenceSuper || !$essenceOrdinaire || !$gasoil) {
            $this->command->error('Tous les carburants ne sont pas disponibles. Lancez d\'abord ProduitSeeder.');
            return;
        }

        // Cuves à créer (seulement pour les 3 carburants)
        $cuves = [
            [
                'nom' => 'Cuve Essence Super N°1',
                'numero' => 'C-ESS-001',
                'produit_id' => $essenceSuper->id,
                'capacite' => 50000.00, // 50 000 litres
                'quantiteAlerte' => 5000.00, // Alerte à 5 000 litres
                'quantiteNiveauActuel' => 35000.00, // 70% plein
                'quantiteDerniereMesure' => 35500.00,
                'actif' => 'actif',
            ],
            [
                'nom' => 'Cuve Essence Super N°2',
                'numero' => 'C-ESS-002',
                'produit_id' => $essenceSuper->id,
                'capacite' => 50000.00,
                'quantiteAlerte' => 5000.00,
                'quantiteNiveauActuel' => 42000.00, // 84% plein
                'quantiteDerniereMesure' => 42200.00,
                'actif' => 'actif',
            ],
            [
                'nom' => 'Cuve Essence Ordinaire N°1',
                'numero' => 'C-ORD-001',
                'produit_id' => $essenceOrdinaire->id,
                'capacite' => 40000.00, // 40 000 litres
                'quantiteAlerte' => 4000.00,
                'quantiteNiveauActuel' => 28000.00, // 70% plein
                'quantiteDerniereMesure' => 28300.00,
                'actif' => 'actif',
            ],
            [
                'nom' => 'Cuve Gasoil N°1',
                'numero' => 'C-GAS-001',
                'produit_id' => $gasoil->id,
                'capacite' => 80000.00, // 80 000 litres (plus grosse capacité pour gasoil)
                'quantiteAlerte' => 8000.00,
                'quantiteNiveauActuel' => 65000.00, // 81% plein
                'quantiteDerniereMesure' => 65400.00,
                'actif' => 'actif',
            ],
            [
                'nom' => 'Cuve Gasoil N°2',
                'numero' => 'C-GAS-002',
                'produit_id' => $gasoil->id,
                'capacite' => 80000.00,
                'quantiteAlerte' => 8000.00,
                'quantiteNiveauActuel' => 58000.00, // 72% plein
                'quantiteDerniereMesure' => 58200.00,
                'actif' => 'actif',
            ],
            // Cuve en maintenance
            [
                'nom' => 'Cuve Essence Super N°3',
                'numero' => 'C-ESS-003',
                'produit_id' => $essenceSuper->id,
                'capacite' => 50000.00,
                'quantiteAlerte' => 5000.00,
                'quantiteNiveauActuel' => 0.00, // Vide pour maintenance
                'quantiteDerniereMesure' => 0.00,
                'actif' => 'maintenance',
            ],
            // Cuve de réserve
            [
                'nom' => 'Cuve de Réserve Gasoil',
                'numero' => 'C-GAS-RES',
                'produit_id' => $gasoil->id,
                'capacite' => 60000.00,
                'quantiteAlerte' => 6000.00,
                'quantiteNiveauActuel' => 25000.00, // Réserve partielle
                'quantiteDerniereMesure' => 25100.00,
                'actif' => 'actif',
            ],
        ];

        foreach ($cuves as $cuveData) {
            Cuve::create([
                'user_id' => $admin->id,
                'produit_id' => $cuveData['produit_id'],
                'nom' => $cuveData['nom'],
                'numero' => $cuveData['numero'],
                'capacite' => $cuveData['capacite'],
                'quantiteAlerte' => $cuveData['quantiteAlerte'],
                'quantiteNiveauActuel' => $cuveData['quantiteNiveauActuel'],
                'quantiteDerniereMesure' => $cuveData['quantiteDerniereMesure'],
                'actif' => $cuveData['actif'],
            ]);
        }

        $this->command->info('✅ ' . count($cuves) . ' cuves de stockage créées avec succès !');
    }
}

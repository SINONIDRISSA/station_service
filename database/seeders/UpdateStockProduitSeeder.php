<?php

namespace Database\Seeders;

use App\Models\Produit;
use App\Models\Cuve;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateStockProduitSeeder extends Seeder
{
    /**
     * Synchronise les stocks des produits avec les cuves.
     */
    public function run(): void
    {
        $this->command->info('🔄 Synchronisation des stocks produits avec les cuves...');

        $produits = Produit::with('cuves')->where('type', 'carburant')->get();

        foreach ($produits as $produit) {
            // Calculer le stock total des cuves pour ce produit
            $stockTotalCuves = $produit->cuves->sum('quantiteNiveauActuel');

            // Mettre à jour le stock du produit
            $ancienStock = $produit->stockActuel;
            $produit->stockActuel = $stockTotalCuves;
            $produit->save();

            $this->command->info("📦 {$produit->nom}:");
            $this->command->info("   - Ancien stock: " . number_format($ancienStock, 2) . " L");
            $this->command->info("   - Nouveau stock: " . number_format($stockTotalCuves, 2) . " L");
            $this->command->info("   - Cuves: " . $produit->cuves->count());
        }

        $this->command->info('✅ Synchronisation terminée avec succès !');
    }
}

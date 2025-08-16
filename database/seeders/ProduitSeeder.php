<?php

namespace Database\Seeders;

use App\Models\Produit;
use App\Models\User;
use App\Models\Categorie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer un utilisateur admin pour créer les produits
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé. Veuillez d\'abord créer un utilisateur admin.');
            return;
        }

        // Créer la catégorie Carburant uniquement
        $categorieCarburant = Categorie::firstOrCreate(
            ['nom' => 'Carburant'],
            [
                'user_id' => $admin->id,
                'actif' => true
            ]
        );

        // Produits à créer - UNIQUEMENT LES CARBURANTS (Essence et Gasoil)
        $produits = [
            // ESSENCE SUPER
            [
                'nom' => 'Essence Super',
                'code' => 'ESS-SUPER',
                'type' => 'carburant',
                'prixAchat' => 750.00, // Prix d'achat par litre en FCFA
                'margePourcentage' => 13.33, // Marge sur carburant
                'prixVente' => 850.00, // Prix de vente calculé
                'stockMinimum' => 5000.00, // Litres
                'stockMaximum' => 20000.00,
                'stockActuel' => 0.00, // Sera calculé après création des cuves
            ],
            // ESSENCE ORDINAIRE
            [
                'nom' => 'Essence Ordinaire',
                'code' => 'ESS-ORD',
                'type' => 'carburant',
                'prixAchat' => 700.00,
                'margePourcentage' => 14.29,
                'prixVente' => 800.00,
                'stockMinimum' => 3000.00,
                'stockMaximum' => 15000.00,
                'stockActuel' => 0.00, // Sera calculé après création des cuves
            ],
            // GASOIL
            [
                'nom' => 'Gasoil',
                'code' => 'GASOIL',
                'type' => 'carburant',
                'prixAchat' => 680.00,
                'margePourcentage' => 14.71,
                'prixVente' => 780.00,
                'stockMinimum' => 8000.00,
                'stockMaximum' => 25000.00,
                'stockActuel' => 0.00, // Sera calculé après création des cuves
            ],
        ];

        // Créer les produits carburants uniquement
        foreach ($produits as $produitData) {
            // Vérifier si le produit existe déjà
            $existingProduit = Produit::where('code', $produitData['code'])->first();

            if (!$existingProduit) {
                $produit = Produit::create([
                    'user_id' => $admin->id,
                    'categorie_id' => $categorieCarburant->id,
                    'nom' => $produitData['nom'],
                    'code' => $produitData['code'],
                    'image' => '', // Image vide par défaut
                    'type' => $produitData['type'],
                    'prixAchat' => $produitData['prixAchat'],
                    'margePourcentage' => $produitData['margePourcentage'],
                    'prixVente' => $produitData['prixVente'],
                    'prixUnitaire' => $produitData['prixVente'], // prixUnitaire = prixVente
                    'stockMinimum' => $produitData['stockMinimum'],
                    'stockMaximum' => $produitData['stockMaximum'],
                    'stockActuel' => $produitData['stockActuel'],
                    'actif' => true,
                ]);

                $this->command->info("✅ Produit créé: {$produit->nom} (carburant) - Stock: {$produit->stockActuel} litres");
            } else {
                $this->command->warn("⚠️  Produit déjà existant: {$produitData['nom']} (code: {$produitData['code']})");
            }
        }

        $this->command->info('🎉 Seeder des produits CARBURANTS terminé avec succès!');
        $this->command->info('📊 Total produits créés: ' . Produit::count());
        $this->command->info('⛽ Carburants seulement: ' . Produit::where('type', 'carburant')->count());
    }
}

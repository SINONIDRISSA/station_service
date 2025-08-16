<?php

namespace Database\Seeders;

use App\Models\FournisseurLivraisonProduitReglement;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Livraison;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseurLivraisonProduitReglementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer l'utilisateur admin
        $adminUser = User::where('email', 'admin@yerbatop.com')->first();
        $userId = $adminUser ? $adminUser->id : User::first()->id;

        // Récupérer quelques fournisseurs et SEULEMENT les carburants
        $fournisseurs = Fournisseur::limit(5)->get();
        $produits = Produit::where('type', 'carburant')->get(); // Seulement les carburants
        $livraisons = Livraison::limit(5)->get();

        if ($fournisseurs->count() == 0 || $produits->count() == 0) {
            $this->command->warn('⚠️ Assurez-vous d\'avoir des fournisseurs et carburants avant d\'exécuter ce seeder');
            return;
        }

        // États disponibles
        $etatsCommande = ['en_attente', 'confirmee', 'en_cours', 'livree', 'annulee'];
        $etatsLivraison = ['prevue', 'en_transit', 'livree', 'retardee', 'annulee'];
        $etatsResolu = ['en_cours', 'resolu', 'probleme', 'litige'];

        // Commandes de test détaillées
        $commandes = [
            [
                'user_id' => $userId,
                'fournisseur_id' => $fournisseurs->first()->id,
                'produit_id' => $produits->first()->id,
                'livraison_id' => $livraisons->first()->id ?? null,
                'reglement_id' => null,
                'dateCommande' => now()->subDays(20)->format('Y-m-d'),
                'quantiteCommande' => 5000.000,
                'quantiteLivraison' => 5000.000,
                'dateLivraison' => now()->subDays(18)->format('Y-m-d'),
                'PrixLivraison' => 2750000.00,
                'etatCommande' => 'livree',
                'etatLivraison' => 'livree',
                'etatResolu' => 'resolu',
                'numeroCommande' => 'CMD-ESS-001',
                'bonDeCommande' => 'BC-ESS-001',
                'actif' => 'actif',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(18),
            ],
            [
                'user_id' => $userId,
                'fournisseur_id' => $fournisseurs->skip(1)->first()->id,
                'produit_id' => $produits->skip(1)->first()->id,
                'livraison_id' => $livraisons->skip(1)->first()->id ?? null,
                'reglement_id' => null,
                'dateCommande' => now()->subDays(15)->format('Y-m-d'),
                'quantiteCommande' => 3000.000,
                'quantiteLivraison' => 2950.000,
                'dateLivraison' => now()->subDays(12)->format('Y-m-d'),
                'PrixLivraison' => 1620000.00,
                'etatCommande' => 'livree',
                'etatLivraison' => 'livree',
                'etatResolu' => 'probleme',
                'numeroCommande' => 'CMD-GAZ-002',
                'bonDeCommande' => 'BC-GAZ-002',
                'actif' => 'actif',
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(12),
            ],
            [
                'user_id' => $userId,
                'fournisseur_id' => $fournisseurs->skip(2)->first()->id,
                'produit_id' => $produits->skip(2)->first()->id, // Gasoil
                'livraison_id' => null,
                'reglement_id' => null,
                'dateCommande' => now()->subDays(10)->format('Y-m-d'),
                'quantiteCommande' => 8000.000,
                'quantiteLivraison' => null,
                'dateLivraison' => null,
                'PrixLivraison' => null,
                'etatCommande' => 'en_cours',
                'etatLivraison' => 'prevue',
                'etatResolu' => 'en_cours',
                'numeroCommande' => 'CMD-DIE-003',
                'bonDeCommande' => 'BC-DIE-003',
                'actif' => 'actif',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
            [
                'user_id' => $userId,
                'fournisseur_id' => $fournisseurs->skip(3)->first()->id,
                'produit_id' => $produits->skip(1)->first()->id, // Essence Ordinaire
                'livraison_id' => null,
                'reglement_id' => null,
                'dateCommande' => now()->subDays(5)->format('Y-m-d'),
                'quantiteCommande' => 1500.000,
                'quantiteLivraison' => null,
                'dateLivraison' => null,
                'PrixLivraison' => null,
                'etatCommande' => 'confirmee',
                'etatLivraison' => null,
                'etatResolu' => 'en_cours',
                'numeroCommande' => 'CMD-HUI-004',
                'bonDeCommande' => 'BC-HUI-004',
                'actif' => 'actif',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'user_id' => $userId,
                'fournisseur_id' => $fournisseurs->skip(4)->first()->id ?? $fournisseurs->first()->id,
                'produit_id' => $produits->first()->id, // Essence Super
                'livraison_id' => null,
                'reglement_id' => null,
                'dateCommande' => now()->subDays(2)->format('Y-m-d'),
                'quantiteCommande' => 2500.000,
                'quantiteLivraison' => null,
                'dateLivraison' => null,
                'PrixLivraison' => null,
                'etatCommande' => 'en_attente',
                'etatLivraison' => null,
                'etatResolu' => 'en_cours',
                'numeroCommande' => 'CMD-MIX-005',
                'bonDeCommande' => 'BC-MIX-005',
                'actif' => 'actif',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
        ];

        // Insérer les commandes détaillées
        foreach ($commandes as $commande) {
            if ($commande['fournisseur_id'] && $commande['produit_id']) {
                FournisseurLivraisonProduitReglement::create($commande);
            }
        }

        // Générer des commandes aléatoires supplémentaires
        for ($i = 6; $i <= 25; $i++) {
            $fournisseur = $fournisseurs->random();
            $produit = $produits->random();
            $livraison = $livraisons->random();

            $dateCommande = now()->subDays(rand(1, 30));
            $etatCommande = collect($etatsCommande)->random();

            // Logique conditionnelle selon l'état
            $quantiteCommande = rand(1000, 10000);
            $quantiteLivraison = null;
            $dateLivraison = null;
            $prixLivraison = null;
            $etatLivraison = null;

            if (in_array($etatCommande, ['livree', 'en_cours'])) {
                $quantiteLivraison = $quantiteCommande - rand(0, 100); // Petite variation
                $dateLivraison = $dateCommande->copy()->addDays(rand(2, 7))->format('Y-m-d');
                $prixLivraison = $quantiteLivraison * rand(400, 800); // Prix par litre/kg
                $etatLivraison = $etatCommande === 'livree' ? 'livree' : collect($etatsLivraison)->random();
            }

            FournisseurLivraisonProduitReglement::create([
                'user_id' => $userId,
                'fournisseur_id' => $fournisseur->id,
                'produit_id' => $produit->id,
                'livraison_id' => rand(0, 1) ? $livraison->id : null,
                'reglement_id' => null,
                'dateCommande' => $dateCommande->format('Y-m-d'),
                'quantiteCommande' => $quantiteCommande,
                'quantiteLivraison' => $quantiteLivraison,
                'dateLivraison' => $dateLivraison,
                'PrixLivraison' => $prixLivraison,
                'etatCommande' => $etatCommande,
                'etatLivraison' => $etatLivraison,
                'etatResolu' => collect($etatsResolu)->random(),
                'numeroCommande' => 'CMD-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'bonDeCommande' => 'BC-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'actif' => collect(['actif', 'actif', 'actif', 'inactif'])->random(), // Plus d'actifs
                'created_at' => $dateCommande,
                'updated_at' => $dateLivraison ? $dateCommande->copy()->addDays(rand(2, 7)) : $dateCommande,
            ]);
        }

        $this->command->info('✅ Commandes et livraisons créées avec succès !');
    }
}

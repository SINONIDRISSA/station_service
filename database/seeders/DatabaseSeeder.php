<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🚀 Début du seeding de la base de données...');

        // 1. Créer les rôles en premier
        $this->call([
            RoleSeeder::class,
        ]);

        // 2. Créer un secteur temporaire et les utilisateurs
        $this->call([
            UserSeeder::class, // Ce seeder va créer secteur ET utilisateurs
        ]);

        // 2.5. Créer les stations (après les utilisateurs)
        $this->call([
            StationSeeder::class,
        ]);

        // 3. Créer les secteurs supplémentaires
        $this->call([
            SecteurSeeder::class,
        ]);

        // 4. Créer les données de base (catégories, modes de paiement)
        $this->call([
            CategorieSeeder::class,
            ModeDePaiementSeeder::class,
            BanqueSeeder::class,
        ]);

        // 4.5. Créer les clients spéciaux (après les stations)
        $this->call([
            ClientSeeder::class,
        ]);

        // 5. Créer les produits (dépendent des catégories)
        $this->call([
            ProduitSeeder::class,
        ]);

        // 6. Créer l'infrastructure (cuves, pompes, équipes)
        $this->call([
            CuveSeeder::class,
            UpdateStockProduitSeeder::class, // Synchroniser stocks après création des cuves
            PompeSeeder::class,
            EquipeSeeder::class,
        ]);

        // 6.5. Créer les configurations opérationnelles (après infrastructure)
        $this->call([
            AffecterCuvePompeModeDePaimentSeeder::class,
        ]);

        // 7. Créer les fournisseurs
        $this->call([
            FournisseurSeeder::class,
        ]);

        // 8. Créer les livraisons
        $this->call([
            LivraisonSeeder::class,
        ]);

        // 9. Créer les commandes complexes (dépendent de tout ce qui précède)
        $this->call([
            FournisseurLivraisonProduitReglementSeeder::class,
        ]);

        // 10. Créer les données financières
        $this->call([
            BeneficiaireSeeder::class,
            ReglementSeeder::class,
            DepenseSeeder::class,
        ]);

        // 11. Créer les pompistes et données de vente
        $this->call([
            PompisteSeeder::class,
            IndexPompeSeeder::class,
            VenteSeeder::class,
        ]);

        // 12. Créer les dépôts bancaires (après les ventes)
        $this->call([
            DepotBancaireSeeder::class,
        ]);

        // Créer un utilisateur de test par défaut si pas déjà créé
        if (!User::where('email', 'test@example.com')->exists()) {
            $adminSecteur = \App\Models\Secteur::where('nom', 'Administration')->first();
            $adminUser = User::where('email', 'admin@yerbatop.com')->first();

            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'user_creator_id' => $adminUser ? $adminUser->id : null,
                'secteur_id' => $adminSecteur ? $adminSecteur->id : null,
                'actif' => '1',
            ]);
        }

        $this->command->info('✅ Seeding terminé avec succès !');
        $this->command->info('📊 Base de données peuplée avec des données de test');
        $this->command->line('');
        $this->command->info('👤 Utilisateurs créés :');
        $this->command->line('   - Admin: admin@yerbatop.com');
        $this->command->line('   - Test: test@example.com');
        $this->command->line('');
        $this->command->info('⛽ Système de vente par pompiste configuré !');
        $this->command->line('   - 12 pompistes créés avec numéros P001-P012');
        $this->command->line('   - Index de pompes avec services en cours et terminés');
        $this->command->line('   - Ventes avec différents modes de paiement');
        $this->command->line('   - Support clients spéciaux et facturation');
        $this->command->line('   - Prix automatiques et multi-modes de paiement');
        $this->command->line('   - Gestion des pertes et écarts de caisse');
        $this->command->line('');
        $this->command->info('🏦 Système de dépôts bancaires configuré !');
        $this->command->line('   - Dépôts journaliers, hebdomadaires et mensuels');
        $this->command->line('   - Justificatifs de dépôt et validation workflow');
        $this->command->line('   - Calcul automatique des écarts de recette');
        $this->command->line('');
        $this->command->info('🎯 Vous pouvez maintenant tester l\'interface Filament !');
    }
}

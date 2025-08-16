<?php

namespace Database\Seeders;

use App\Models\DepotBancaire;
use App\Models\Vente;
use App\Models\User;
use App\Models\Banque;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DepotBancaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏦 Création des dépôts bancaires...');

        // Vérifier qu'on a des gérants et des banques
        $gerants = User::where('type_utilisateur', 'gerant')->get();
        $banques = Banque::all();

        if ($gerants->isEmpty()) {
            $this->command->warn('Aucun gérant trouvé. Créez des gérants d\'abord.');
            return;
        }

        if ($banques->isEmpty()) {
            $this->command->warn('Aucune banque trouvée. Créez des banques d\'abord.');
            return;
        }

        // Récupérer un gérant qui peut valider
        $validateur = $gerants->first();

        // Récupérer toutes les dates de ventes existantes
        $datesVentes = Vente::selectRaw('DATE(date_heure_vente) as date')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->pluck('date');

        $this->command->info("Dates de ventes trouvées: " . $datesVentes->count());
        $datesVentes->each(function($date) {
            $this->command->line("  - {$date}");
        });

        if ($datesVentes->isEmpty()) {
            $this->command->warn('Aucune vente trouvée. Créez des ventes d\'abord.');
            return;
        }

        // Créer des dépôts pour les dates de ventes existantes
        $this->command->info('📅 Création des dépôts pour les dates de ventes existantes...');
        foreach ($datesVentes as $date) {
            $gerant = $gerants->random();
            $banque = $banques->random();
            
            // Calculer la recette théorique pour cette journée
            $recetteJour = Vente::whereDate('date_heure_vente', $date)
                ->where('statut', 'validee')
                ->sum('montant_total');
            
            $this->command->line("  Recette pour {$date}: {$recetteJour} FCFA");
            
            if ($recetteJour != 0) { // Accepter même les recettes négatives pour les tests
                // Pour les recettes négatives, créer un montant déposé positif minimal
                if ($recetteJour < 0) {
                    $montantDepose = rand(10000, 50000); // Montant fixe pour test
                } else {
                    // Ajouter un écart réaliste (-2% à +1%)
                    $ecartPourcentage = rand(-200, 100) / 100; // -2% à +1%
                    $montantDepose = $recetteJour + ($recetteJour * $ecartPourcentage / 100);
                }
                
                $statut = rand(0, 10) < 8 ? 'valide' : 'rejete';
                
                $depot = DepotBancaire::create([
                    'user_id' => $gerant->id,
                    'banque_id' => $banque->id,
                    'numero_depot' => 'DEP' . Carbon::parse($date)->format('Ymd') . rand(1000, 9999),
                    'date_depot' => $date,
                    'heure_depot' => rand(9, 16) . ':' . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT),
                    'montant_depose' => round($montantDepose, 2),
                    'type_periode' => 'jour',
                    'periode_debut' => $date,
                    'periode_fin' => $date,
                    'recette_calculee' => $recetteJour,
                    'ecart_montant' => round($montantDepose - $recetteJour, 2),
                    'justification_ecart' => abs($montantDepose - $recetteJour) > 1000 ? 
                        'Écart dû aux frais de service et monnaie rendue' : null,
                    'statut' => $statut,
                    'numero_compte' => '1234567890',
                    'numero_bordereau' => 'BOR-' . Carbon::parse($date)->format('Ymd'),
                    'observations' => $statut === 'rejete' ? 'Documents non conformes' : null,
                    'valide_par' => $statut === 'valide' ? $validateur->id : null,
                    'date_validation' => $statut === 'valide' ? 
                        Carbon::parse($date)->addHours(rand(2, 8)) : null,
                    'actif' => true,
                ]);
                
                $this->command->line("  ✅ Dépôt créé: {$depot->numero_depot} - {$depot->montant_depose} FCFA pour {$date} ({$depot->statut})");
            } else {
                $this->command->line("  ⚠️  Aucune recette pour {$date}");
            }
        }

        $totalDepots = DepotBancaire::count();
        $this->command->info("✅ {$totalDepots} dépôts bancaires créés avec succès !");
        
        // Statistiques
        $stats = [
            'En préparation' => DepotBancaire::where('statut', 'en_preparation')->count(),
            'Déposés' => DepotBancaire::where('statut', 'depose')->count(),
            'Validés' => DepotBancaire::where('statut', 'valide')->count(),
            'Rejetés' => DepotBancaire::where('statut', 'rejete')->count(),
        ];
        
        $this->command->table(['Statut', 'Nombre'], collect($stats)->map(fn($count, $statut) => [$statut, $count])->toArray());
    }
}

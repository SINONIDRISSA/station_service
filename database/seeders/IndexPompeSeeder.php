<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IndexPompe;
use App\Models\Pompe;
use App\Models\User;
use App\Models\Equipe;
use Carbon\Carbon;

class IndexPompeSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $pompes = Pompe::all();
        $pompistes = User::where('type_utilisateur', 'pompiste')->get();
        $equipes = Equipe::all();

        if ($pompes->isEmpty() || $pompistes->isEmpty() || $equipes->isEmpty()) {
            $this->command->error('Données manquantes : pompes, pompistes ou équipes. Veuillez d\'abord créer ces éléments.');
            return;
        }

        // Créer des index pour aujourd'hui et hier
        $dates = [
            Carbon::yesterday(),
            Carbon::today(),
        ];

        foreach ($dates as $date) {
            foreach ($pompes->take(6) as $index => $pompe) {
                // Déterminer l'équipe selon l'heure
                $heureDebut = $date->copy()->setTime(8, 0); // 8h00
                $heureFin = $date->copy()->setTime(16, 0);   // 16h00

                // Pour aujourd'hui, seulement les 2 premières pompes sont en cours
                if ($date->isToday()) {
                    if ($index < 2) {
                        // Services en cours (seulement 2)
                        $heureFin = null;
                        $statut = 'en_cours';
                    } else {
                        // Services terminés aujourd'hui (4)
                        $statut = 'termine';
                    }
                } else {
                    // Hier, tous terminés
                    $statut = 'termine';
                }

                // Assigner les pompistes selon les équipes
                $equipeMatin = $equipes->where('nom', 'Équipe Matin')->first() ?? $equipes->first();
                $pompiste = $pompistes->where('equipe_id', $equipeMatin->id)->skip($index % 2)->first() ?? $pompistes->first();

                // Index de base pour cette pompe (simule les vrais index de pompes)
                $indexBase = 100000 + ($index * 50000); // Base de 100,000L + 50,000L par pompe
                $litresJournaliers = rand(300, 1200); // Entre 300L et 1200L par jour réaliste
                $joursEcoules = max(1, $date->diffInDays(Carbon::create(2025, 1, 1))); // Au moins 1 jour
                $indexDebut = $indexBase + ($joursEcoules * $litresJournaliers);
                $indexFin = $statut === 'termine' ? $indexDebut + rand(200, 800) : null;
                $litresVendus = $indexFin ? $indexFin - $indexDebut : null;

                // Calculer recettes si service terminé
                $recetteTheorique = null;
                $recetteRemise = null;
                $ecartRecette = null;
                $produit = null;

                if ($statut === 'termine' && $litresVendus) {
                    // Récupérer le prix du produit
                    $produit = $pompe->cuves()->first()?->produit;
                    $prixProduit = $produit ? $produit->prixVente : 650;

                    $recetteTheorique = round($litresVendus * $prixProduit);
                    // Simuler des écarts réalistes : entre -100 et +100 FCFA
                    $ecartSimule = rand(-100, 100);
                    $recetteRemise = $recetteTheorique - $ecartSimule;
                    $ecartRecette = $recetteTheorique - $recetteRemise;
                }

                $indexPompeData = [
                    'pompe_id' => $pompe->id,
                    'pompiste_id' => $pompiste->id,
                    'equipe_id' => $pompiste->equipe_id,
                    'date_service' => $date->toDateString(),
                    'heure_debut' => $heureDebut->toTimeString(),
                    'heure_fin' => $heureFin?->toTimeString(),
                    'index_debut' => $indexDebut,
                    'index_fin' => $indexFin,
                    'litres_vendus' => $litresVendus,
                    'recette_theorique' => $recetteTheorique,
                    'recette_remise' => $recetteRemise,
                    'ecart_recette' => $ecartRecette,
                    'statut' => $statut,
                    'observations' => $statut === 'en_cours' ? 'Service en cours' : 'Service normal terminé',

                    // Champs de validation pour les services terminés
                    'detail_paiements_remis' => $statut === 'termine' ? [
                        ['type' => 'especes', 'montant' => round($recetteRemise * 0.7)],
                        ['type' => 'cartes', 'montant' => round($recetteRemise * 0.2)],
                        ['type' => 'bons', 'montant' => round($recetteRemise * 0.1)]
                    ] : null,
                    'valide_par' => $statut === 'termine' ? User::where('type_utilisateur', 'admin')->first()?->id : null,
                    'date_validation' => $statut === 'termine' ? $heureFin : null,
                    'commentaire_validation' => $statut === 'termine' ? 'Validation automatique' : null,
                    'heure_validation' => $statut === 'termine' ? $heureFin : null,
                    'validateur_id' => $statut === 'termine' ? User::where('type_utilisateur', 'admin')->first()?->id : null,
                    'prix_unitaire_reel' => $statut === 'termine' ? ($produit?->prixVente ?? 650) : null,
                    'controle_effectue' => $statut === 'termine',
                    'ecart_autorise' => 50.00,
                    'ecart_valide' => $statut === 'termine' ? (abs($ecartRecette ?? 0) <= 50) : false,
                    'statut_validation' => $statut === 'termine' ? (abs($ecartRecette ?? 0) <= 50 ? 'valide' : 'en_revision') : 'en_attente',
                    'date_cloture_definitive' => $statut === 'termine' && abs($ecartRecette ?? 0) <= 50 ? $heureFin : null,
                    'justification_ecart' => $statut === 'termine' && abs($ecartRecette ?? 0) > 50 ?
                        "Écart de " . number_format($ecartRecette, 0) . " FCFA - Vérification nécessaire" : null,
                    'anomalies_detectees' => $statut === 'termine' && abs($ecartRecette ?? 0) > 50 ?
                        "Écart supérieur à la tolérance autorisée" : null,
                ];

                // Vérifier si l'index existe déjà
                $existingIndex = IndexPompe::where('pompe_id', $pompe->id)
                    ->where('date_service', $date->toDateString())
                    ->first();

                if (!$existingIndex) {
                    IndexPompe::create($indexPompeData);
                    $this->command->info("Index créé : Pompe {$pompe->nom} - {$date->format('d/m/Y')} - {$pompiste->name}");
                }
            }

            // Créer quelques index pour l'équipe de l'après-midi (si la date n'est pas aujourd'hui)
            if (!$date->isToday()) {
                foreach ($pompes->skip(3)->take(3) as $index => $pompe) {
                    $equipeApresMidi = $equipes->where('nom', 'Équipe Après-midi')->first() ?? $equipes->skip(1)->first() ?? $equipes->first();
                    $pompiste = $pompistes->where('equipe_id', $equipeApresMidi->id)->skip($index % 2)->first() ?? $pompistes->skip(2)->first();

                    $heureDebut = $date->copy()->setTime(16, 0); // 16h00
                    $heureFin = $date->copy()->setTime(22, 0);   // 22h00

                    $heureDebut = $date->copy()->setTime(16, 0); // 16h00
                    $heureFin = $date->copy()->setTime(22, 0);   // 22h00

                    $indexBase = 100000 + (($index + 3) * 50000); // Base différente pour après-midi
                    $litresMatinApresMidi = rand(200, 600); // Service après-midi plus court
                    $joursEcoules = max(1, $date->diffInDays(Carbon::create(2025, 1, 1)));
                    $indexDebut = $indexBase + ($joursEcoules * 800) + 1000; // Après le service du matin
                    $indexFin = $indexDebut + $litresMatinApresMidi;
                    $litresVendus = $indexFin - $indexDebut;

                    // Calculer recettes pour service après-midi
                    $produit = $pompe->cuves()->first()?->produit;
                    $prixProduit = $produit ? $produit->prixVente : 650;
                    $recetteTheorique = round($litresVendus * $prixProduit);
                    $ecartSimule = rand(-80, 80);
                    $recetteRemise = $recetteTheorique - $ecartSimule;
                    $ecartRecette = $recetteTheorique - $recetteRemise;

                    $indexPompeData = [
                        'pompe_id' => $pompe->id,
                        'pompiste_id' => $pompiste->id,
                        'equipe_id' => $pompiste->equipe_id,
                        'date_service' => $date->toDateString(),
                        'heure_debut' => $heureDebut->toTimeString(),
                        'heure_fin' => $heureFin->toTimeString(),
                        'index_debut' => $indexDebut,
                        'index_fin' => $indexFin,
                        'litres_vendus' => $litresVendus,
                        'recette_theorique' => $recetteTheorique,
                        'recette_remise' => $recetteRemise,
                        'ecart_recette' => $ecartRecette,
                        'statut' => 'termine',
                        'observations' => 'Service après-midi terminé',

                        // Champs de validation pour après-midi
                        'detail_paiements_remis' => [
                            ['type' => 'especes', 'montant' => round($recetteRemise * 0.6)],
                            ['type' => 'cartes', 'montant' => round($recetteRemise * 0.3)],
                            ['type' => 'bons', 'montant' => round($recetteRemise * 0.1)]
                        ],
                        'valide_par' => User::where('type_utilisateur', 'admin')->first()?->id,
                        'date_validation' => $heureFin->toTimeString(),
                        'commentaire_validation' => 'Service après-midi validé',
                        'heure_validation' => $heureFin->toTimeString(),
                        'validateur_id' => User::where('type_utilisateur', 'admin')->first()?->id,
                        'prix_unitaire_reel' => $prixProduit,
                        'controle_effectue' => true,
                        'ecart_autorise' => 50.00,
                        'ecart_valide' => abs($ecartRecette) <= 50,
                        'statut_validation' => abs($ecartRecette) <= 50 ? 'valide' : 'en_revision',
                        'date_cloture_definitive' => abs($ecartRecette) <= 50 ? $heureFin->toTimeString() : null,
                        'justification_ecart' => abs($ecartRecette) > 50 ?
                            "Écart PM de " . number_format($ecartRecette, 0) . " FCFA" : null,
                        'anomalies_detectees' => abs($ecartRecette) > 50 ?
                            "Écart après-midi supérieur à la tolérance" : null,
                    ];

                    // Vérifier unicité
                    $existingIndex = IndexPompe::where('pompe_id', $pompe->id)
                        ->where('pompiste_id', $pompiste->id)
                        ->where('date_service', $date->toDateString())
                        ->where('heure_debut', $heureDebut->toTimeString())
                        ->first();

                    if (!$existingIndex) {
                        IndexPompe::create($indexPompeData);
                        $this->command->info("Index après-midi créé : Pompe {$pompe->nom} - {$date->format('d/m/Y')} - {$pompiste->name}");
                    }
                }
            }
        }

        $this->command->info('Seeding des index de pompes terminé avec succès !');
    }
}

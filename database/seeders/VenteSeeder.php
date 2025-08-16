<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vente;
use App\Models\IndexPompe;
use App\Models\Produit;
use App\Models\ModeDePaiement;
use App\Models\User;
use Carbon\Carbon;

class VenteSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Récupérer l'utilisateur admin pour valider les ventes
        $adminUser = User::where('email', 'admin@yerbatop.com')->first();
        if (!$adminUser) {
            $adminUser = User::first(); // Fallback sur le premier utilisateur
        }

        $indexPompes = IndexPompe::where('statut', 'termine')->get();
        $produits = Produit::where('type', 'carburant')->get(); // Seulement les carburants
        $modesPaiement = ModeDePaiement::all();

        if ($indexPompes->isEmpty() || $produits->isEmpty() || $modesPaiement->isEmpty()) {
            $this->command->error('Données manquantes : index de pompes terminés, produits carburants ou modes de paiement.');
            $this->command->error("Index terminés: {$indexPompes->count()}, Carburants: {$produits->count()}, Modes: {$modesPaiement->count()}");
            return;
        }

        // Créer des ventes pour chaque index de pompe terminé
        foreach ($indexPompes as $indexPompe) {
            // Récupérer les produits compatibles avec cette pompe (via ses cuves)
            $produitsCompatibles = $indexPompe->pompe->cuves->map->produit->filter()->unique('id');

            if ($produitsCompatibles->isEmpty()) {
                $this->command->error("Aucun produit compatible trouvé pour la pompe {$indexPompe->pompe->nom}");
                continue;
            }

            // Créer entre 3 et 8 ventes par service
            $nombreVentes = rand(3, 8);

            for ($i = 0; $i < $nombreVentes; $i++) {
                $produit = $produitsCompatibles->random();
                $modePaiement = $modesPaiement->random();

                // Quantité aléatoire réaliste pour les carburants
                $quantiteMin = 5;
                $quantiteMax = match($produit->nom) {
                    'Essence Super' => 60,
                    'Essence Ordinaire' => 50,
                    'Gasoil' => 80,
                    default => 40,
                };
                $quantite = rand($quantiteMin * 100, $quantiteMax * 100) / 100; // Précision au centilitre

                // Prix avec une légère variation
                $prixUnitaire = $produit->prixVente + (rand(-5, 5) / 100);
                $montantTotal = $quantite * $prixUnitaire;

                // Date et heure aléatoire dans la plage du service
                $dateService = Carbon::parse($indexPompe->date_service);
                $heureDebut = $dateService->copy()->setTimeFromTimeString($indexPompe->heure_debut);

                if ($indexPompe->heure_fin) {
                    $heureFin = $dateService->copy()->setTimeFromTimeString($indexPompe->heure_fin);
                    $heureVente = $heureDebut->copy()->addMinutes(rand(0, $heureFin->diffInMinutes($heureDebut)));
                } else {
                    // Service en cours - prendre une heure entre le début et maintenant
                    $maintenant = Carbon::now();
                    if ($maintenant->isSameDay($dateService) && $maintenant->gte($heureDebut)) {
                        $heureVente = $heureDebut->copy()->addMinutes(rand(0, $maintenant->diffInMinutes($heureDebut)));
                    } else {
                        // Utiliser une durée par défaut de 4 heures
                        $heureVente = $heureDebut->copy()->addMinutes(rand(0, 240));
                    }
                }

                // Index de la pompe pour cette vente
                $progressionService = $i / $nombreVentes;
                $indexAvant = $indexPompe->index_debut + ($indexPompe->litres_vendus * $progressionService);
                $indexApres = $indexAvant + $quantite;

                // Informations selon le mode de paiement
                $numeroBon = null;
                $numeroTicket = null;
                $numeroCarte = null;
                $referenceTransaction = null;

                switch ($modePaiement->nom) {
                    case 'Bon':
                        $numeroBon = 'BON' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                        $referenceTransaction = $numeroBon;
                        break;
                    case 'Ticket':
                        $numeroTicket = 'TKT' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                        $referenceTransaction = $numeroTicket;
                        break;
                    case 'Carte':
                        $numeroCarte = '**** **** **** ' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
                        $referenceTransaction = 'TXN' . date('YmdHis') . rand(100, 999);
                        break;
                    case 'Espèces':
                        // Pas de référence pour les espèces
                        break;
                }

                $venteData = [
                    'pompe_id' => $indexPompe->pompe_id,
                    'pompiste_id' => $indexPompe->pompiste_id,
                    'equipe_id' => $indexPompe->equipe_id,
                    'produit_id' => $produit->id,
                    'mode_de_paiement_id' => $modePaiement->id,
                    'index_pompe_id' => $indexPompe->id,
                    'date_heure_vente' => $heureVente,
                    'quantite' => $quantite,
                    'prix_unitaire' => $prixUnitaire,
                    'montant_total' => $montantTotal,
                    'numero_bon' => $numeroBon,
                    'numero_ticket' => $numeroTicket,
                    'numero_carte' => $numeroCarte,
                    'reference_transaction' => $referenceTransaction,
                    'index_avant_vente' => $indexAvant,
                    'index_apres_vente' => $indexApres,
                    'statut' => 'en_attente', // Créer d'abord en attente
                    'observations' => rand(1, 5) === 1 ? 'Vente normale' : null,
                ];

                try {
                    $vente = Vente::create($venteData);

                    // Valider la vente (90% des cas) pour déclencher l'impact sur les stocks
                    if (rand(1, 10) > 1) {
                        $vente->valider($adminUser->id);
                        $this->command->info("Vente créée : {$vente->numero_vente} - {$quantite}L {$produit->nom} - {$montantTotal} CFA");
                    } else {
                        $this->command->info("Vente en cours créée : {$vente->numero_vente}");
                    }
                } catch (\Exception $e) {
                    $this->command->error("Erreur lors de la création de la vente : " . $e->getMessage());
                }
            }
        }

        // Créer quelques ventes pour les services en cours
        $indexEnCours = IndexPompe::where('statut', 'en_cours')->take(3)->get();

        foreach ($indexEnCours as $indexPompe) {
            // Récupérer les produits compatibles avec cette pompe (via ses cuves)
            $produitsCompatibles = $indexPompe->pompe->cuves->map->produit->filter()->unique('id');

            if ($produitsCompatibles->isEmpty()) {
                $this->command->error("Aucun produit compatible trouvé pour la pompe {$indexPompe->pompe->nom}");
                continue;
            }

            // Créer 1-3 ventes pour les services en cours
            $nombreVentes = rand(1, 3);

            for ($i = 0; $i < $nombreVentes; $i++) {
                $produit = $produitsCompatibles->random();
                $modePaiement = $modesPaiement->random();

                $quantite = rand(1000, 5000) / 100; // 10-50 litres
                $prixUnitaire = $produit->prixVente;
                $montantTotal = $quantite * $prixUnitaire;

                // Heure dans les dernières heures
                $heureVente = Carbon::now()->subMinutes(rand(30, 180));

                $indexAvant = $indexPompe->index_debut + ($i * 25);
                $indexApres = $indexAvant + $quantite;

                $venteData = [
                    'pompe_id' => $indexPompe->pompe_id,
                    'pompiste_id' => $indexPompe->pompiste_id,
                    'equipe_id' => $indexPompe->equipe_id,
                    'produit_id' => $produit->id,
                    'mode_de_paiement_id' => $modePaiement->id,
                    'index_pompe_id' => $indexPompe->id,
                    'date_heure_vente' => $heureVente,
                    'quantite' => $quantite,
                    'prix_unitaire' => $prixUnitaire,
                    'montant_total' => $montantTotal,
                    'index_avant_vente' => $indexAvant,
                    'index_apres_vente' => $indexApres,
                    'statut' => 'en_attente', // En attente de validation
                    'observations' => 'Service en cours',
                ];

                try {
                    $vente = Vente::create($venteData);
                    $this->command->info("Vente en cours créée : {$vente->numero_vente}");
                } catch (\Exception $e) {
                    $this->command->error("Erreur : " . $e->getMessage());
                }
            }
        }

        $this->command->info('Seeding des ventes terminé avec succès !');
    }
}

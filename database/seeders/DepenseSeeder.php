<?php

namespace Database\Seeders;

use App\Models\Depense;
use App\Models\Fournisseur;
use App\Models\ModeDePaiement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DepenseSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les IDs nécessaires
        $fournisseurs = Fournisseur::pluck('id')->toArray();
        $modesPaiement = ModeDePaiement::pluck('id')->toArray();
        $users = User::pluck('id')->toArray();
        $gerants = User::where('type_utilisateur', 'gerant')->pluck('id')->toArray();

        // Dépenses variées pour une station-service
        $depenses = [
            // Entretien Station
            [
                'libelle' => 'Réparation du toit de la station',
                'categorie_depense' => 'entretien_station',
                'sous_categorie' => 'Toiture',
                'description' => 'Réparation des fuites du toit principal de la station',
                'montant_ht' => 750000,
                'date_depense' => Carbon::now()->subDays(15),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(10),
                'numero_facture' => 'FC-2024-001',
                'date_facture' => Carbon::now()->subDays(14),
            ],
            [
                'libelle' => 'Peinture des bureaux administratifs',
                'categorie_depense' => 'entretien_station',
                'sous_categorie' => 'Peinture',
                'description' => 'Rafraîchissement de la peinture des bureaux',
                'montant_ht' => 125000,
                'date_depense' => Carbon::now()->subDays(5),
                'statut_paiement' => 'en_attente',
                'numero_facture' => 'FC-2024-002',
                'date_facture' => Carbon::now()->subDays(4),
                'date_echeance' => Carbon::now()->addDays(25),
            ],

            // Entretien Pompes
            [
                'libelle' => 'Révision complète pompe n°1',
                'categorie_depense' => 'entretien_pompes',
                'sous_categorie' => 'Maintenance préventive',
                'description' => 'Révision complète de la pompe essence n°1 avec changement de filtres',
                'montant_ht' => 350000,
                'date_depense' => Carbon::now()->subDays(20),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(18),
                'numero_facture' => 'PM-2024-001',
                'date_facture' => Carbon::now()->subDays(19),
            ],
            [
                'libelle' => 'Remplacement pistolet pompe n°3',
                'categorie_depense' => 'entretien_pompes',
                'sous_categorie' => 'Pièces détachées',
                'description' => 'Remplacement du pistolet défaillant de la pompe diesel n°3',
                'montant_ht' => 85000,
                'date_depense' => Carbon::now()->subDays(8),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(6),
                'numero_facture' => 'PM-2024-002',
                'date_facture' => Carbon::now()->subDays(7),
            ],

            // Entretien Cuves
            [
                'libelle' => 'Nettoyage cuve essence 10000L',
                'categorie_depense' => 'entretien_cuves',
                'sous_categorie' => 'Nettoyage',
                'description' => 'Nettoyage et inspection de la cuve essence de 10000L',
                'montant_ht' => 450000,
                'date_depense' => Carbon::now()->subDays(30),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(25),
                'numero_facture' => 'CV-2024-001',
                'date_facture' => Carbon::now()->subDays(29),
                'recurrente' => true,
                'frequence_recurrence' => 'semestrielle',
                'prochaine_echeance' => Carbon::now()->addMonths(6),
            ],

            // Électricité
            [
                'libelle' => 'Facture électricité Janvier 2024',
                'categorie_depense' => 'electricite',
                'description' => 'Consommation électrique de la station pour le mois de janvier',
                'montant_ht' => 285000,
                'date_depense' => Carbon::now()->subDays(25),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(20),
                'numero_facture' => 'SENELEC-202401-001',
                'date_facture' => Carbon::now()->subDays(24),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->addDays(5),
            ],
            [
                'libelle' => 'Facture électricité Février 2024',
                'categorie_depense' => 'electricite',
                'description' => 'Consommation électrique de la station pour le mois de février',
                'montant_ht' => 320000,
                'date_depense' => Carbon::now()->subDays(2),
                'statut_paiement' => 'en_attente',
                'numero_facture' => 'SENELEC-202402-001',
                'date_facture' => Carbon::now()->subDays(1),
                'date_echeance' => Carbon::now()->addDays(28),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->addMonth(),
            ],

            // Eau
            [
                'libelle' => 'Facture eau Janvier-Février 2024',
                'categorie_depense' => 'eau',
                'description' => 'Consommation d\'eau pour les sanitaires et nettoyage',
                'montant_ht' => 65000,
                'date_depense' => Carbon::now()->subDays(10),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(5),
                'numero_facture' => 'SDE-202402-001',
                'date_facture' => Carbon::now()->subDays(9),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->addDays(20),
            ],

            // Salaires
            [
                'libelle' => 'Salaires équipe Janvier 2024',
                'categorie_depense' => 'salaires',
                'description' => 'Paiement des salaires de l\'équipe pour janvier 2024',
                'montant_ht' => 1250000,
                'date_depense' => Carbon::now()->subDays(35),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(30),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->subDays(5),
            ],
            [
                'libelle' => 'Salaires équipe Février 2024',
                'categorie_depense' => 'salaires',
                'description' => 'Paiement des salaires de l\'équipe pour février 2024',
                'montant_ht' => 1250000,
                'date_depense' => Carbon::now()->subDays(5),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(1),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->addDays(25),
            ],

            // Assurance
            [
                'libelle' => 'Assurance station 2024',
                'categorie_depense' => 'assurance',
                'sous_categorie' => 'Assurance tous risques',
                'description' => 'Prime d\'assurance annuelle pour la station-service',
                'montant_ht' => 850000,
                'date_depense' => Carbon::now()->subDays(60),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(55),
                'numero_facture' => 'ASS-2024-001',
                'date_facture' => Carbon::now()->subDays(59),
                'recurrente' => true,
                'frequence_recurrence' => 'annuelle',
                'prochaine_echeance' => Carbon::now()->addYear(),
            ],

            // Équipements
            [
                'libelle' => 'Achat extincteur CO2 5kg',
                'categorie_depense' => 'equipements',
                'sous_categorie' => 'Sécurité incendie',
                'description' => 'Achat d\'un nouvel extincteur CO2 de 5kg pour la zone pompes',
                'montant_ht' => 125000,
                'date_depense' => Carbon::now()->subDays(12),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(10),
                'numero_facture' => 'EQ-2024-001',
                'date_facture' => Carbon::now()->subDays(11),
            ],

            // Nettoyage
            [
                'libelle' => 'Produits de nettoyage',
                'categorie_depense' => 'nettoyage',
                'description' => 'Achat de produits d\'entretien et de nettoyage',
                'montant_ht' => 75000,
                'date_depense' => Carbon::now()->subDays(7),
                'statut_paiement' => 'en_attente',
                'numero_facture' => 'NET-2024-001',
                'date_facture' => Carbon::now()->subDays(6),
                'date_echeance' => Carbon::now()->addDays(24),
            ],

            // Taxes et Impôts
            [
                'libelle' => 'Taxe foncière 2024',
                'categorie_depense' => 'taxes_impots',
                'sous_categorie' => 'Taxe foncière',
                'description' => 'Paiement de la taxe foncière annuelle',
                'montant_ht' => 450000,
                'date_depense' => Carbon::now()->subDays(45),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(40),
                'recurrente' => true,
                'frequence_recurrence' => 'annuelle',
                'prochaine_echeance' => Carbon::now()->addYear(),
            ],

            // Transport
            [
                'libelle' => 'Carburant véhicule de service',
                'categorie_depense' => 'carburant_vehicules',
                'description' => 'Carburant pour le véhicule de service du mois',
                'montant_ht' => 95000,
                'date_depense' => Carbon::now()->subDays(3),
                'statut_paiement' => 'en_attente',
                'numero_facture' => 'CV-2024-001',
                'date_facture' => Carbon::now()->subDays(2),
                'date_echeance' => Carbon::now()->addDays(28),
            ],

            // Sécurité
            [
                'libelle' => 'Maintenance système de surveillance',
                'categorie_depense' => 'securite',
                'sous_categorie' => 'Vidéosurveillance',
                'description' => 'Maintenance trimestrielle du système de vidéosurveillance',
                'montant_ht' => 180000,
                'date_depense' => Carbon::now()->subDays(40),
                'statut_paiement' => 'paye',
                'date_paiement' => Carbon::now()->subDays(35),
                'numero_facture' => 'SEC-2024-001',
                'date_facture' => Carbon::now()->subDays(39),
                'recurrente' => true,
                'frequence_recurrence' => 'trimestrielle',
                'prochaine_echeance' => Carbon::now()->addMonths(3),
            ],

            // Internet/Téléphonie
            [
                'libelle' => 'Abonnement internet et téléphone',
                'categorie_depense' => 'internet',
                'description' => 'Abonnement mensuel internet et téléphonie fixe',
                'montant_ht' => 45000,
                'date_depense' => Carbon::now()->subDays(1),
                'statut_paiement' => 'en_attente',
                'numero_facture' => 'ORANGE-202403-001',
                'date_facture' => Carbon::now(),
                'date_echeance' => Carbon::now()->addDays(30),
                'recurrente' => true,
                'frequence_recurrence' => 'mensuelle',
                'prochaine_echeance' => Carbon::now()->addMonth(),
            ],
        ];

        foreach ($depenses as $depenseData) {
            // Calcul automatique de la TVA et TTC
            $montantHT = $depenseData['montant_ht'];
            $montantTVA = $montantHT * 0.18; // TVA 18% Sénégal
            $montantTTC = $montantHT + $montantTVA;

            $depense = new Depense();
            $depense->fill($depenseData);
            
            // Génération automatique du numéro
            $depense->numero_depense = $depense->genererNumeroDepense();
            
            // Ajout des montants calculés
            $depense->montant_tva = $montantTVA;
            $depense->montant_ttc = $montantTTC;
            
            // Assignation d'un utilisateur et autres relations
            $depense->user_id = fake()->randomElement($users);
            
            // Ajouter un fournisseur si disponible
            if (!empty($fournisseurs)) {
                $depense->fournisseur_id = fake()->randomElement($fournisseurs);
            }
            
            // Ajouter un mode de paiement si disponible
            if (!empty($modesPaiement)) {
                $depense->mode_paiement_id = fake()->randomElement($modesPaiement);
            }
            
            // Ajouter une approbation pour les dépenses payées
            if ($depense->statut_paiement === 'paye' && !empty($gerants)) {
                $depense->approuve_par = fake()->randomElement($gerants);
                $depense->date_approbation = $depense->date_paiement->subDays(1);
            }
            
            // Ajouter une référence de paiement pour les dépenses payées
            if ($depense->statut_paiement === 'paye') {
                $depense->reference_paiement = 'PAY-' . now()->format('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }
            
            $depense->actif = true;
            $depense->save();
        }

        // Ajouter quelques dépenses en retard
        $depensesEnRetard = [
            [
                'libelle' => 'Réparation urgente pompe n°2',
                'categorie_depense' => 'entretien_pompes',
                'sous_categorie' => 'Réparation urgente',
                'description' => 'Réparation urgente de la pompe n°2 en panne',
                'montant_ht' => 275000,
                'date_depense' => Carbon::now()->subDays(45),
                'statut_paiement' => 'en_retard',
                'numero_facture' => 'URG-2024-001',
                'date_facture' => Carbon::now()->subDays(44),
                'date_echeance' => Carbon::now()->subDays(14), // En retard
            ],
            [
                'libelle' => 'Fournitures de bureau',
                'categorie_depense' => 'fournitures_bureau',
                'description' => 'Achat de fournitures de bureau (papiers, stylos, etc.)',
                'montant_ht' => 85000,
                'date_depense' => Carbon::now()->subDays(35),
                'statut_paiement' => 'en_retard',
                'numero_facture' => 'BUR-2024-001',
                'date_facture' => Carbon::now()->subDays(34),
                'date_echeance' => Carbon::now()->subDays(4), // En retard
            ],
        ];

        foreach ($depensesEnRetard as $depenseData) {
            $montantHT = $depenseData['montant_ht'];
            $montantTVA = $montantHT * 0.18;
            $montantTTC = $montantHT + $montantTVA;

            $depense = new Depense();
            $depense->fill($depenseData);
            $depense->numero_depense = $depense->genererNumeroDepense();
            $depense->montant_tva = $montantTVA;
            $depense->montant_ttc = $montantTTC;
            $depense->user_id = fake()->randomElement($users);
            
            if (!empty($fournisseurs)) {
                $depense->fournisseur_id = fake()->randomElement($fournisseurs);
            }
            
            if (!empty($modesPaiement)) {
                $depense->mode_paiement_id = fake()->randomElement($modesPaiement);
            }
            
            $depense->actif = true;
            $depense->save();
        }

        $this->command->info('Dépenses créées avec succès !');
        $this->command->info('Total des dépenses: ' . Depense::count());
        $this->command->info('Dépenses en attente: ' . Depense::where('statut_paiement', 'en_attente')->count());
        $this->command->info('Dépenses payées: ' . Depense::where('statut_paiement', 'paye')->count());
        $this->command->info('Dépenses en retard: ' . Depense::where('statut_paiement', 'en_retard')->count());
        $this->command->info('Dépenses récurrentes: ' . Depense::where('recurrente', true)->count());
    }
}

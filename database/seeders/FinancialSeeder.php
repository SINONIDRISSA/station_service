<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Caisse;
use App\Models\TransfertFond;
use App\Models\MouvementCaisse;
use App\Models\RapportJournalier;
use App\Models\User;
use App\Models\Banque;
use App\Models\ModeDePaiement;

class FinancialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des caisses de test
        $caissePrincipale = Caisse::create([
            'nom' => 'Caisse Principale',
            'type_caisse' => 'principale',
            'description' => 'Caisse principale de la station',
            'localisation' => 'Bureau Manager',
            'solde_initial' => 100000,
            'solde_actuel' => 150000,
            'limite_maximale' => 500000,
            'seuil_alerte' => 50000,
            'responsable_id' => User::where('type_utilisateur', 'gerant')->first()?->id,
            'active' => true,
        ]);

        $caisseSecondaire = Caisse::create([
            'nom' => 'Caisse Pompe 1',
            'type_caisse' => 'secondaire',
            'description' => 'Caisse de la pompe 1',
            'localisation' => 'Îlot 1',
            'solde_initial' => 50000,
            'solde_actuel' => 75000,
            'limite_maximale' => 200000,
            'seuil_alerte' => 20000,
            'responsable_id' => User::where('type_utilisateur', 'caissier')->first()?->id,
            'active' => true,
        ]);

        $coffreFort = Caisse::create([
            'nom' => 'Coffre-fort Principal',
            'type_caisse' => 'coffre_fort',
            'description' => 'Coffre-fort pour la sécurisation des fonds',
            'localisation' => 'Bureau Sécurisé',
            'solde_initial' => 200000,
            'solde_actuel' => 300000,
            'limite_maximale' => 1000000,
            'seuil_alerte' => 100000,
            'responsable_id' => User::where('type_utilisateur', 'gerant')->first()?->id,
            'active' => true,
        ]);

        // Créer des transferts de fonds
        $banque = Banque::first();
        $user = User::first();

        if ($banque && $user) {
            TransfertFond::create([
                'numero_transfert' => 'TF-' . date('Y') . '-001',
                'type_transfert' => 'caisse_vers_banque',
                'caisse_source_id' => $caissePrincipale->id,
                'banque_destination_id' => $banque->id,
                'montant' => 100000,
                'date_transfert' => now()->addDay()->toDateString(),
                'motif' => 'excedent_caisse',
                'description' => 'Versement de l\'excédent de caisse en banque',
                'demande_par' => $user->id,
                'statut' => 'en_attente',
            ]);

            TransfertFond::create([
                'numero_transfert' => 'TF-' . date('Y') . '-002',
                'type_transfert' => 'caisse_vers_caisse',
                'caisse_source_id' => $caisseSecondaire->id,
                'caisse_destination_id' => $coffreFort->id,
                'montant' => 50000,
                'date_transfert' => now()->toDateString(),
                'motif' => 'securisation',
                'description' => 'Dépôt au coffre-fort pour sécurisation',
                'demande_par' => $user->id,
                'statut' => 'valide',
            ]);
        }

        // Créer des mouvements de caisse
        $modePaiement = ModeDePaiement::first();

        if ($modePaiement) {
            // Mouvements d'entrée
            MouvementCaisse::create([
                'numero_mouvement' => 'MV-' . date('Y') . '-001',
                'caisse_id' => $caissePrincipale->id,
                'type_mouvement' => 'entree',
                'categorie_mouvement' => 'vente_carburant',
                'montant' => 25000,
                'description' => 'Vente de carburant - Essence',
                'mode_paiement_id' => $modePaiement->id,
                'effectue_par' => $user->id,
                'reference_externe' => 'FAC-001',
                'valide' => true,
                'valide_par' => $user->id,
                'date_validation' => now(),
            ]);

            MouvementCaisse::create([
                'numero_mouvement' => 'MV-' . date('Y') . '-002',
                'caisse_id' => $caisseSecondaire->id,
                'type_mouvement' => 'entree',
                'categorie_mouvement' => 'vente_carburant',
                'montant' => 18000,
                'description' => 'Vente de carburant - Gasoil',
                'mode_paiement_id' => $modePaiement->id,
                'effectue_par' => $user->id,
                'reference_externe' => 'FAC-002',
                'valide' => true,
                'valide_par' => $user->id,
                'date_validation' => now(),
            ]);

            // Mouvements de sortie
            MouvementCaisse::create([
                'numero_mouvement' => 'MV-' . date('Y') . '-003',
                'caisse_id' => $caissePrincipale->id,
                'type_mouvement' => 'sortie',
                'categorie_mouvement' => 'depense_fourniture',
                'montant' => 5000,
                'description' => 'Achat de fournitures de bureau',
                'mode_paiement_id' => $modePaiement->id,
                'effectue_par' => $user->id,
                'reference_externe' => 'FOUR-001',
                'valide' => false,
            ]);
        }

        // Créer des rapports journaliers
        RapportJournalier::create([
            'numero_rapport' => 'RJ-' . date('Y-m-d') . '-001',
            'caisse_id' => $caissePrincipale->id,
            'date_rapport' => today(),
            'solde_ouverture' => 120000,
            'solde_fermeture' => 150000,
            'solde_theorique' => 148000,
            'ecart' => 2000,
            'total_ventes_carburant' => 40000,
            'total_ventes_boutique' => 5000,
            'total_autres_recettes' => 0,
            'total_recettes' => 45000,
            'total_depenses' => 5000,
            'total_transferts_banque' => 10000,
            'total_autres_sorties' => 0,
            'total_sorties' => 15000,
            'detail_modes_paiement' => json_encode([
                'especes' => 80000,
                'carte_bancaire' => 35000,
                'mobile_money' => 25000,
                'cheques' => 5000,
                'virements' => 5000
            ]),
            'observations' => 'Légère différence détectée - à vérifier',
            'etabli_par' => $user->id,
            'date_etablissement' => now(),
            'statut' => 'etabli',
        ]);

        RapportJournalier::create([
            'numero_rapport' => 'RJ-' . date('Y-m-d') . '-002',
            'caisse_id' => $caisseSecondaire->id,
            'date_rapport' => today(),
            'solde_ouverture' => 60000,
            'solde_fermeture' => 75000,
            'solde_theorique' => 75000,
            'ecart' => 0,
            'total_ventes_carburant' => 18000,
            'total_ventes_boutique' => 0,
            'total_autres_recettes' => 0,
            'total_recettes' => 18000,
            'total_depenses' => 3000,
            'total_transferts_banque' => 0,
            'total_autres_sorties' => 0,
            'total_sorties' => 3000,
            'detail_modes_paiement' => json_encode([
                'especes' => 45000,
                'carte_bancaire' => 20000,
                'mobile_money' => 10000,
                'cheques' => 0,
                'virements' => 0
            ]),
            'observations' => 'Aucune anomalie détectée',
            'etabli_par' => $user->id,
            'date_etablissement' => now(),
            'statut' => 'approuve',
            'verifie_par' => $user->id,
            'date_verification' => now(),
            'approuve_par' => $user->id,
            'date_approbation' => now(),
        ]);
    }
}

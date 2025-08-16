<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le premier utilisateur admin
        $adminUser = User::where('email', 'admin@yerbatop.com')->first();
        $userId = $adminUser ? $adminUser->id : User::first()->id;

        // Fournisseurs personnes physiques - Burkina Faso
        $fournisseursPhysiques = [
            [
                'user_id' => $userId,
                'nom' => 'Ouedraogo',
                'prenom' => 'Moussa',
                'raisonsociale' => null,
                'type' => 'physique',
                'adresse' => 'Secteur 15, Rue 15.45, Ouagadougou, Burkina Faso',
                'telephone' => '+226 70 12 34 56',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => 'Kaboré',
                'prenom' => 'Fatimata',
                'raisonsociale' => null,
                'type' => 'physique',
                'adresse' => 'Secteur 22, Avenue Charles de Gaulle, Ouagadougou, Burkina Faso',
                'telephone' => '+226 76 45 67 89',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => 'Sawadogo',
                'prenom' => 'Ibrahim',
                'raisonsociale' => null,
                'type' => 'physique',
                'adresse' => 'Secteur 7, Zone du Bois, Bobo-Dioulasso, Burkina Faso',
                'telephone' => '+226 78 23 45 67',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => 'Compaoré',
                'prenom' => 'Aminata',
                'raisonsociale' => null,
                'type' => 'physique',
                'adresse' => 'Secteur 12, Rue de la Révolution, Koudougou, Burkina Faso',
                'telephone' => '+226 71 89 12 34',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Fournisseurs personnes morales (entreprises) - Burkina Faso
        $fournisseursMorales = [
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'PETROLE BURKINA SARL',
                'type' => 'morale',
                'adresse' => 'Zone Industrielle de Kossodo, Avenue de l\'Indépendance, Ouagadougou, Burkina Faso',
                'telephone' => '+226 25 30 45 67',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'CARBURANTS DU FASO SA',
                'type' => 'morale',
                'adresse' => 'Avenue du Président Sankara, Secteur 4, Ouagadougou, Burkina Faso',
                'telephone' => '+226 25 31 78 90',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'LUBRIFIANTS SAHEL BURKINA',
                'type' => 'morale',
                'adresse' => 'Route de Kaya, Km 5, Zone Industrielle, Ouagadougou, Burkina Faso',
                'telephone' => '+226 25 32 34 12',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'DISTRIBUTION ENERGIE OUEST AFRIQUE',
                'type' => 'morale',
                'adresse' => 'Avenue Kwamé Nkrumah, Secteur 1, Bobo-Dioulasso, Burkina Faso',
                'telephone' => '+226 20 97 67 45',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'FASO PETROLE ET GAZ',
                'type' => 'morale',
                'adresse' => 'Route de Po, Secteur 30, Ouagadougou, Burkina Faso',
                'telephone' => '+226 25 33 12 78',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'nom' => null,
                'prenom' => null,
                'raisonsociale' => 'BURKINA DISTRIBUTION CARBURANTS',
                'type' => 'morale',
                'adresse' => 'Zone Commerciale de Gounghin, Avenue Nelson Mandela, Ouagadougou, Burkina Faso',
                'telephone' => '+226 25 34 56 78',
                'image' => null,
                'actif' => 'actif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insérer les fournisseurs
        foreach ($fournisseursPhysiques as $fournisseur) {
            Fournisseur::create($fournisseur);
        }

        foreach ($fournisseursMorales as $fournisseur) {
            Fournisseur::create($fournisseur);
        }

        $this->command->info('✅ 10 Fournisseurs burkinabè créés avec succès !');
        $this->command->info('👤 Personnes physiques: 4');
        $this->command->info('🏢 Entreprises: 6');
        $this->command->info('🌍 Localisation: Burkina Faso (Ouagadougou, Bobo-Dioulasso, Koudougou)');
    }
}

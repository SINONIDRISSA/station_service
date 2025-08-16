<?php

namespace Database\Seeders;

use App\Models\AffecterCuvePompeModeDePaiment;
use App\Models\User;
use App\Models\Cuve;
use App\Models\Pompe;
use App\Models\Equipe;
use App\Models\ModeDePaiement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AffecterCuvePompeModeDePaimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer un utilisateur admin
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé. Veuillez d\'abord créer un utilisateur admin.');
            return;
        }

        // Récupérer les entités nécessaires
        $pompes = Pompe::all();
        $cuves = Cuve::all();
        $equipes = Equipe::where('actif', 'actif')->get();
        $modesPaiement = ModeDePaiement::all();

        if ($pompes->isEmpty() || $cuves->isEmpty() || $equipes->isEmpty() || $modesPaiement->isEmpty()) {
            $this->command->error('Veuillez d\'abord créer les pompes, cuves, équipes et modes de paiement.');
            return;
        }

        // Configurations à créer - version simplifiée
        $configurations = [];
        $configCounter = 1;

        // Prendre seulement les 3 premières pompes et les 3 premières cuves pour un test simple
        $pommesTest = $pompes->take(3);
        $cuvesTest = $cuves->take(3);
        $equipeTest = $equipes->first();
        $modePaiementTest = $modesPaiement->first();

        foreach ($pommesTest as $index => $pompe) {
            $cuve = $cuvesTest->get($index % $cuvesTest->count());

            $configurations[] = [
                'user_id' => $admin->id,
                'cuve_id' => $cuve->id,
                'pompe_id' => $pompe->id,
                'equipe_id' => $equipeTest->id,
                'mode_de_paiement_id' => $modePaiementTest->id,
                'affecter_id' => 'AFF-' . str_pad($configCounter++, 3, '0', STR_PAD_LEFT),
                'dateBranchement' => now()->subDays(rand(1, 30)),
                'prixVenteCourant' => $this->getPrixByProduit($cuve->produit?->code),
                'prix_subvention_etat' => $this->getSubventionByProduit($cuve->produit?->code),
                'dateFinSubventionEtat' => now()->addMonths(rand(3, 12)),
                'quantiteTotaleVendue' => rand(5000, 50000),
                'index_debut' => 0,
                'index_fin' => 0,
            ];
        }

        foreach ($configurations as $configData) {
            AffecterCuvePompeModeDePaiment::create($configData);
        }

        $this->command->info('✅ ' . count($configurations) . ' configurations opérationnelles créées avec succès !');
    }

    /**
     * Obtenir le prix de vente selon le type de produit
     */
    private function getPrixByProduit(?string $code): float
    {
        return match ($code) {
            'ESS-SUPER' => 850.00,
            'ESS-ORD' => 800.00,
            'GASOIL' => 780.00,
            'PETROLE' => 650.00,
            default => 750.00,
        };
    }

    /**
     * Obtenir la subvention selon le type de produit
     */
    private function getSubventionByProduit(?string $code): float
    {
        return match ($code) {
            'ESS-SUPER' => 25.00,
            'ESS-ORD' => 30.00,
            'GASOIL' => 40.00, // Plus subventionné
            'PETROLE' => 20.00,
            default => 25.00,
        };
    }
}

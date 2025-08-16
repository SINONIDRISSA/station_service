<?php

namespace Database\Seeders;

use App\Models\ModeDePaiement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModeDePaiementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le premier utilisateur admin créé
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé pour créer les modes de paiement.');
            return;
        }

        $modesPaiement = [
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Espèces',
                'modeDePaiement_type' => 'especes',
                'actif' => 'actif'
            ],
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Carte Bancaire',
                'modeDePaiement_type' => 'carte_bancaire',
                'actif' => 'actif'
            ],
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Chèque',
                'modeDePaiement_type' => 'cheque',
                'actif' => 'actif'
            ],
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Mobile Money',
                'modeDePaiement_type' => 'mobile_money',
                'actif' => 'actif'
            ],
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Virement Bancaire',
                'modeDePaiement_type' => 'virement',
                'actif' => 'actif'
            ],
            [
                'user_id' => $admin->id,
                'modeDePaiement_nom' => 'Crédit Client',
                'modeDePaiement_type' => 'credit',
                'actif' => 'actif'
            ]
        ];

        foreach ($modesPaiement as $mode) {
            ModeDePaiement::create($mode);
        }

        $this->command->info('✅ ' . count($modesPaiement) . ' modes de paiement créés avec succès !');
    }
}

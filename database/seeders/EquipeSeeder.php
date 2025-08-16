<?php

namespace Database\Seeders;

use App\Models\Equipe;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer un utilisateur admin pour créer les équipes
        $admin = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['superadmin', 'administrateur']);
        })->first();

        if (!$admin) {
            $this->command->error('Aucun administrateur trouvé. Veuillez d\'abord créer un utilisateur admin.');
            return;
        }

        // Récupérer les chefs d'équipe potentiels
        $chefsEquipe = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['chef_equipe', 'gerant']);
        })->get();

        // Équipes à créer
        $equipes = [
            [
                'nom' => 'Équipe du Matin',
                'chef_equipe_id' => $chefsEquipe->first()?->id,
                'description' => 'Équipe responsable de l\'ouverture de la station et du service matinal (6h-14h)',
                'heure_debut' => '06:00:00',
                'heure_fin' => '14:00:00',
                'pause_debut' => '10:00:00',
                'pause_fin' => '10:30:00',
                'jours_travail' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'],
                'actif' => 'actif',
            ],
            [
                'nom' => 'Équipe de l\'Après-midi',
                'chef_equipe_id' => $chefsEquipe->skip(1)->first()?->id ?? $chefsEquipe->first()?->id,
                'description' => 'Équipe responsable du service de l\'après-midi et de la soirée (14h-22h)',
                'heure_debut' => '14:00:00',
                'heure_fin' => '22:00:00',
                'pause_debut' => '18:00:00',
                'pause_fin' => '18:30:00',
                'jours_travail' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'],
                'actif' => 'actif',
            ],
            [
                'nom' => 'Équipe de Nuit',
                'chef_equipe_id' => $chefsEquipe->skip(2)->first()?->id ?? $chefsEquipe->first()?->id,
                'description' => 'Équipe responsable du service nocturne et de la sécurité (22h-6h)',
                'heure_debut' => '22:00:00',
                'heure_fin' => '06:00:00',
                'pause_debut' => '02:00:00',
                'pause_fin' => '02:30:00',
                'jours_travail' => ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'],
                'actif' => 'actif',
            ],
            [
                'nom' => 'Équipe Week-end',
                'chef_equipe_id' => $chefsEquipe->first()?->id,
                'description' => 'Équipe spécialisée pour les services du week-end avec horaires étendus',
                'heure_debut' => '08:00:00',
                'heure_fin' => '20:00:00',
                'pause_debut' => '12:00:00',
                'pause_fin' => '13:00:00',
                'jours_travail' => ['samedi', 'dimanche'],
                'actif' => 'actif',
            ],
            [
                'nom' => 'Équipe Maintenance',
                'chef_equipe_id' => $chefsEquipe->first()?->id,
                'description' => 'Équipe technique responsable de la maintenance préventive et curative',
                'heure_debut' => '07:00:00',
                'heure_fin' => '15:00:00',
                'pause_debut' => '11:00:00',
                'pause_fin' => '11:30:00',
                'jours_travail' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
                'actif' => 'actif',
            ],
            [
                'nom' => 'Équipe de Secours',
                'chef_equipe_id' => $chefsEquipe->first()?->id,
                'description' => 'Équipe de remplacement pour les congés et absences',
                'heure_debut' => '08:00:00',
                'heure_fin' => '16:00:00',
                'pause_debut' => '12:00:00',
                'pause_fin' => '12:30:00',
                'jours_travail' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
                'actif' => 'inactive', // Activée selon les besoins
            ],
            [
                'nom' => 'Équipe Formation',
                'chef_equipe_id' => $chefsEquipe->first()?->id,
                'description' => 'Équipe dédiée à la formation des nouveaux employés',
                'heure_debut' => '09:00:00',
                'heure_fin' => '17:00:00',
                'pause_debut' => '12:30:00',
                'pause_fin' => '13:30:00',
                'jours_travail' => ['lundi', 'mercredi', 'vendredi'],
                'actif' => 'en_formation',
            ],
        ];

        foreach ($equipes as $equipeData) {
            Equipe::create([
                'user_id' => $admin->id,
                'nom' => $equipeData['nom'],
                'chef_equipe_id' => $equipeData['chef_equipe_id'],
                'description' => $equipeData['description'],
                'heure_debut' => $equipeData['heure_debut'],
                'heure_fin' => $equipeData['heure_fin'],
                'pause_debut' => $equipeData['pause_debut'],
                'pause_fin' => $equipeData['pause_fin'],
                'jours_travail' => json_encode($equipeData['jours_travail']),
                'actif' => $equipeData['actif'],
            ]);
        }

        $this->command->info('✅ ' . count($equipes) . ' équipes de travail créées avec succès !');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipe;
use Illuminate\Support\Facades\Hash;

class PompisteSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $equipes = Equipe::all();

        if ($equipes->isEmpty()) {
            $this->command->error('Aucune équipe trouvée. Veuillez d\'abord créer des équipes.');
            return;
        }

        $pompistes = [
            [
                'name' => 'OUEDRAOGO Moussa',
                'firstname' => 'Moussa',
                'email' => 'moussa.ouedraogo@station.com',
                'telephone' => '70123456',
                'sexe' => 'M',
                'birthdate' => '1995-03-15',
                'numero_pompiste' => 'P001',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Matin')->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'KABORE Fatimata',
                'firstname' => 'Fatimata',
                'email' => 'fatimata.kabore@station.com',
                'telephone' => '70234567',
                'sexe' => 'F',
                'birthdate' => '1992-08-22',
                'numero_pompiste' => 'P002',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Matin')->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'SAWADOGO Ibrahim',
                'firstname' => 'Ibrahim',
                'email' => 'ibrahim.sawadogo@station.com',
                'telephone' => '70345678',
                'sexe' => 'M',
                'birthdate' => '1998-01-10',
                'numero_pompiste' => 'P003',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Après-midi')->first()?->id ?? $equipes->skip(1)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'TRAORE Aminata',
                'firstname' => 'Aminata',
                'email' => 'aminata.traore@station.com',
                'telephone' => '70456789',
                'sexe' => 'F',
                'birthdate' => '1996-11-05',
                'numero_pompiste' => 'P004',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Après-midi')->first()?->id ?? $equipes->skip(1)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'ZONGO Adama',
                'firstname' => 'Adama',
                'email' => 'adama.zongo@station.com',
                'telephone' => '70567890',
                'sexe' => 'M',
                'birthdate' => '1994-06-18',
                'numero_pompiste' => 'P005',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Soir')->first()?->id ?? $equipes->skip(2)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'OUATTARA Salif',
                'firstname' => 'Salif',
                'email' => 'salif.ouattara@station.com',
                'telephone' => '70678901',
                'sexe' => 'M',
                'birthdate' => '1997-04-12',
                'numero_pompiste' => 'P006',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Soir')->first()?->id ?? $equipes->skip(2)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'COMPAORÉ Mariam',
                'firstname' => 'Mariam',
                'email' => 'mariam.compaore@station.com',
                'telephone' => '70789012',
                'sexe' => 'F',
                'birthdate' => '1993-09-30',
                'numero_pompiste' => 'P007',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Nuit')->first()?->id ?? $equipes->skip(3)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'NACRO Paul',
                'firstname' => 'Paul',
                'email' => 'paul.nacro@station.com',
                'telephone' => '70890123',
                'sexe' => 'M',
                'birthdate' => '1999-02-14',
                'numero_pompiste' => 'P008',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Nuit')->first()?->id ?? $equipes->skip(3)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'SANOGO Aissata',
                'firstname' => 'Aissata',
                'email' => 'aissata.sanogo@station.com',
                'telephone' => '70901234',
                'sexe' => 'F',
                'birthdate' => '1991-12-08',
                'numero_pompiste' => 'P009',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Weekend')->first()?->id ?? $equipes->skip(4)->first()?->id ?? $equipes->first()->id,
            ],
            [
                'name' => 'BARRO Souleymane',
                'firstname' => 'Souleymane',
                'email' => 'souleymane.barro@station.com',
                'telephone' => '71012345',
                'sexe' => 'M',
                'birthdate' => '1996-07-25',
                'numero_pompiste' => 'P010',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->where('nom', 'Équipe Weekend')->first()?->id ?? $equipes->skip(4)->first()?->id ?? $equipes->first()->id,
            ],
            // Quelques pompistes de réserve
            [
                'name' => 'DIALLO Boureima',
                'firstname' => 'Boureima',
                'email' => 'boureima.diallo@station.com',
                'telephone' => '71123456',
                'sexe' => 'M',
                'birthdate' => '2000-05-03',
                'numero_pompiste' => 'P011',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->first()->id, // Équipe par défaut
            ],
            [
                'name' => 'KONE Rokiatou',
                'firstname' => 'Rokiatou',
                'email' => 'rokiatou.kone@station.com',
                'telephone' => '71234567',
                'sexe' => 'F',
                'birthdate' => '1998-10-16',
                'numero_pompiste' => 'P012',
                'type_utilisateur' => 'pompiste',
                'actif' => '1',
                'equipe_id' => $equipes->first()->id, // Équipe par défaut
            ],
        ];

        foreach ($pompistes as $pompisteData) {
            // Ajouter un mot de passe par défaut pour les pompistes
            $pompisteData['password'] = Hash::make('pompiste123');

            // Vérifier si le pompiste existe déjà
            $existingPompiste = User::where('numero_pompiste', $pompisteData['numero_pompiste'])->first();

            if (!$existingPompiste) {
                User::create($pompisteData);
                $this->command->info("Pompiste créé : {$pompisteData['name']} ({$pompisteData['numero_pompiste']})");
            } else {
                $this->command->warn("Pompiste existe déjà : {$pompisteData['numero_pompiste']}");
            }
        }

        $this->command->info('Seeding des pompistes terminé avec succès !');
    }
}

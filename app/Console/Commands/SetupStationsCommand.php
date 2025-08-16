<?php

namespace App\Console\Commands;

use App\Models\Station;
use App\Models\User;
use App\Models\Caisse;
use App\Models\Pompe;
use App\Models\Cuve;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SetupStationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup-stations
                           {--assign-users : Assigner les utilisateurs existants aux stations}
                           {--create-demo-data : Créer des données de démonstration}
                           {--station= : ID de la station spécifique à configurer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure les stations et assigne les utilisateurs/équipements aux stations appropriées';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏪 Configuration des stations multi-sites pour le Burkina Faso...');

        if ($this->option('assign-users')) {
            $this->assignUsersToStations();
        }

        if ($this->option('create-demo-data')) {
            $this->createDemoData();
        }

        if ($this->option('station')) {
            $this->configureSpecificStation($this->option('station'));
        }

        if (!$this->option('assign-users') && !$this->option('create-demo-data') && !$this->option('station')) {
            $this->showStationsStatus();
        }

        $this->info('✅ Configuration terminée avec succès !');

        return 0;
    }

    private function assignUsersToStations()
    {
        $this->info('👥 Attribution des utilisateurs aux stations...');

        $stations = Station::all();
        $users = User::whereNull('station_id')->get();

        if ($users->isEmpty()) {
            $this->warn('Aucun utilisateur sans station trouvé.');
            return;
        }

        $this->table(
            ['ID', 'Nom', 'Email', 'Rôle'],
            $users->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->roles->pluck('name')->join(', ')
                ];
            })
        );

        foreach ($users as $user) {
            $stationOptions = $stations->pluck('nom', 'id')->toArray();
            $stationOptions['skip'] = 'Ignorer cet utilisateur';

            $choice = $this->choice(
                "Assigner {$user->name} ({$user->email}) à quelle station ?",
                $stationOptions,
                'skip'
            );

            if ($choice !== 'skip') {
                $stationId = array_search($choice, $stationOptions);
                $user->update(['station_id' => $stationId]);
                $this->info("✅ {$user->name} assigné à {$choice}");
            }
        }
    }

    private function createDemoData()
    {
        $this->info('🏗️  Création de données de démonstration...');

        $stations = Station::all();

        foreach ($stations as $station) {
            // Créer une caisse principale pour chaque station
            $caisse = Caisse::firstOrCreate([
                'nom' => "Caisse Principale - {$station->nom}",
                'station_id' => $station->id,
            ], [
                'description' => "Caisse principale de la station {$station->nom}",
                'solde_initial' => 1000000, // 1M FCFA
                'solde_actuel' => 1000000,
                'limite_maximale' => 5000000, // 5M FCFA
                'seuil_alerte' => 100000, // 100k FCFA
                'type_caisse' => 'principale',
                'localisation' => 'Bureau principal',
                'active' => true,
                'user_creator_id' => User::first()->id ?? '1',
            ]);

            $this->info("✅ Caisse créée pour {$station->nom}");
        }
    }

    private function configureSpecificStation($stationId)
    {
        $station = Station::find($stationId);

        if (!$station) {
            $this->error("Station avec ID {$stationId} introuvable.");
            return;
        }

        $this->info("🔧 Configuration de la station: {$station->nom}");

        // Afficher les statistiques de la station
        $users = User::where('station_id', $station->id)->count();
        $caisses = Caisse::where('station_id', $station->id)->count();
        $pompes = Pompe::where('station_id', $station->id)->count();
        $cuves = Cuve::where('station_id', $station->id)->count();

        $this->table(
            ['Élément', 'Nombre'],
            [
                ['Utilisateurs', $users],
                ['Caisses', $caisses],
                ['Pompes', $pompes],
                ['Cuves', $cuves],
            ]
        );
    }

    private function showStationsStatus()
    {
        $this->info('📊 État actuel des stations:');

        $stations = Station::with(['users', 'caisses', 'pompes', 'cuves'])->get();

        $data = $stations->map(function ($station) {
            return [
                'ID' => $station->id,
                'Nom' => $station->nom,
                'Ville' => $station->ville,
                'Utilisateurs' => $station->users->count(),
                'Caisses' => $station->caisses->count(),
                'Pompes' => $station->pompes->count(),
                'Cuves' => $station->cuves->count(),
                'Active' => $station->active ? '✅' : '❌',
            ];
        });

        $this->table(
            ['ID', 'Nom', 'Ville', 'Utilisateurs', 'Caisses', 'Pompes', 'Cuves', 'Active'],
            $data
        );

        $this->info("\n💡 Commandes disponibles:");
        $this->line("  php artisan app:setup-stations --assign-users     # Assigner les utilisateurs");
        $this->line("  php artisan app:setup-stations --create-demo-data # Créer des données de démo");
        $this->line("  php artisan app:setup-stations --station=ID       # Configurer une station spécifique");
    }
}

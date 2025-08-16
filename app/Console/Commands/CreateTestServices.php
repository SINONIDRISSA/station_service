<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\IndexPompe;
use App\Models\User;
use App\Models\Pompe;
use App\Models\Equipe;

class CreateTestServices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:create-services {--count=3}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create multiple test services for different pompistes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->option('count');

        $this->info("=== SERVICES ACTUELS ===");
        $existingServices = IndexPompe::whereDate('date_service', today())
            ->with(['pompe', 'pompiste', 'equipe'])
            ->get();

        foreach ($existingServices as $service) {
            $this->line("- {$service->pompiste->name} sur {$service->pompe->nom} ({$service->statut})");
        }

        $this->info("\n=== CRÉATION DE NOUVEAUX SERVICES ===");

        // Récupérer les pompistes disponibles
        $pompistes = User::whereHas('roles', function($q) {
            $q->where('name', 'pompiste');
        })->take($count)->get();

        if ($pompistes->count() === 0) {
            $this->error("Aucun pompiste trouvé!");
            return;
        }

        // Récupérer les pompes disponibles
        $pompes = Pompe::take($count)->get();

        if ($pompes->count() === 0) {
            $this->error("Aucune pompe trouvée!");
            return;
        }

        // Récupérer une équipe
        $equipe = Equipe::first();

        if (!$equipe) {
            $this->error("Aucune équipe trouvée!");
            return;
        }

        $created = 0;

        foreach ($pompistes as $index => $pompiste) {
            if (isset($pompes[$index])) {
                // Vérifier si ce pompiste a déjà un service aujourd'hui
                $existingService = IndexPompe::where('pompiste_id', $pompiste->id)
                    ->whereDate('date_service', today())
                    ->where('statut', 'en_cours')
                    ->first();

                if ($existingService) {
                    $this->warn("⚠️  {$pompiste->name} a déjà un service en cours");
                    continue;
                }

                IndexPompe::create([
                    'pompe_id' => $pompes[$index]->id,
                    'pompiste_id' => $pompiste->id,
                    'equipe_id' => $equipe->id,
                    'date_service' => today(),
                    'heure_debut' => now()->subHours($index)->format('H:i:s'),
                    'index_debut' => rand(10000, 50000) + rand(0, 999) / 1000,
                    'statut' => 'en_cours',
                    'created_by' => 1,
                ]);

                $this->info("✅ Service créé: {$pompiste->name} sur {$pompes[$index]->nom}");
                $created++;
            }
        }

        $this->info("\n=== RÉSUMÉ ===");
        $this->info("Services créés: {$created}");

        $allServices = IndexPompe::whereDate('date_service', today())
            ->with(['pompe', 'pompiste', 'equipe'])
            ->where('statut', 'en_cours')
            ->get();

        $this->info("Total services en cours aujourd'hui: " . $allServices->count());

        foreach ($allServices as $service) {
            $this->line("  - {$service->pompiste->name} sur {$service->pompe->nom} (Équipe: {$service->equipe->nom})");
        }
    }
}

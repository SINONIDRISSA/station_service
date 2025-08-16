<?php

require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== SERVICES AUJOURD'HUI ===\n";
$services = \App\Models\IndexPompe::whereDate('date_service', today())
    ->with(['pompe', 'pompiste', 'equipe'])
    ->get();

foreach ($services as $service) {
    echo "ID: {$service->id}\n";
    echo "Pompe: {$service->pompe->nom}\n";
    echo "Pompiste: {$service->pompiste->name}\n";
    echo "Équipe: {$service->equipe->nom}\n";
    echo "Statut: {$service->statut}\n";
    echo "Début: {$service->heure_debut}\n";
    echo "---\n";
}

echo "\n=== CRÉONS PLUSIEURS SERVICES POUR TESTER ===\n";

// Créer plusieurs services pour différents pompistes
$pompistes = \App\Models\User::whereHas('roles', function($q) {
    $q->where('name', 'pompiste');
})->take(3)->get();

$pompes = \App\Models\Pompe::take(3)->get();
$equipe = \App\Models\Equipe::first();

foreach ($pompistes as $index => $pompiste) {
    if (isset($pompes[$index])) {
        \App\Models\IndexPompe::create([
            'pompe_id' => $pompes[$index]->id,
            'pompiste_id' => $pompiste->id,
            'equipe_id' => $equipe->id,
            'date_service' => today(),
            'heure_debut' => now()->subHours($index)->format('H:i:s'),
            'index_debut' => rand(10000, 50000) + rand(0, 999) / 1000,
            'statut' => 'en_cours',
            'created_by' => 1,
        ]);

        echo "✅ Service créé pour: {$pompiste->name} sur {$pompes[$index]->nom}\n";
    }
}

echo "\n=== SERVICES APRÈS CRÉATION ===\n";
$servicesUpdated = \App\Models\IndexPompe::whereDate('date_service', today())
    ->with(['pompe', 'pompiste', 'equipe'])
    ->where('statut', 'en_cours')
    ->get();

echo "Nombre de services en cours: " . $servicesUpdated->count() . "\n";
foreach ($servicesUpdated as $service) {
    echo "- {$service->pompiste->name} sur {$service->pompe->nom}\n";
}

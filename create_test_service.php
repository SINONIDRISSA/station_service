<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Créer un service de test
$pompe = \App\Models\Pompe::first();
$user = \App\Models\User::where('type_utilisateur', 'pompiste')->first();
$equipe = \App\Models\Equipe::first();

if ($pompe && $user && $equipe) {
    \App\Models\IndexPompe::create([
        'pompe_id' => $pompe->id,
        'pompiste_id' => $user->id,
        'equipe_id' => $equipe->id,
        'date_service' => today(),
        'heure_debut' => '06:00',
        'index_debut' => 1450.750,
        'statut' => 'en_cours'
    ]);
    echo "✅ Service de test créé avec succès!\n";
    echo "Pompe: {$pompe->nom}\n";
    echo "Pompiste: {$user->name}\n";
    echo "Équipe: {$equipe->nom}\n";
} else {
    echo "❌ Données manquantes:\n";
    echo "Pompes disponibles: " . \App\Models\Pompe::count() . "\n";
    echo "Pompistes disponibles: " . \App\Models\User::where('type_utilisateur', 'pompiste')->count() . "\n";
    echo "Équipes disponibles: " . \App\Models\Equipe::count() . "\n";
}

// Vérifier le résultat
echo "\nServices en cours aujourd'hui: " . \App\Models\IndexPompe::where('statut', 'en_cours')->whereDate('date_service', today())->count() . "\n";

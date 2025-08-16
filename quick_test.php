<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CRÉATION DE SERVICES DE TEST ===\n";

// Créer des utilisateurs pompistes
$users = [
    ['name' => 'TRAORE Ibrahim', 'email' => 'ibrahim@test.com'],
    ['name' => 'KONE Mariam', 'email' => 'mariam@test.com'],
    ['name' => 'SANGARE Abdoul', 'email' => 'abdoul@test.com']
];

foreach ($users as $userData) {
    $user = \App\Models\User::firstOrCreate(
        ['email' => $userData['email']],
        array_merge($userData, [
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'actif' => true
        ])
    );
    echo "✅ Utilisateur: {$user->name}\n";
}

// Récupérer tous les utilisateurs pour les services
$allUsers = \App\Models\User::whereIn('email', [
    'moussa@test.com',
    'ibrahim@test.com',
    'mariam@test.com',
    'abdoul@test.com'
])->get();

$pompes = \App\Models\Pompe::take(4)->get();
$equipe = \App\Models\Equipe::first();

if (!$equipe) {
    echo "❌ Aucune équipe trouvée!\n";
    exit;
}

echo "\n=== CRÉATION DES SERVICES ===\n";

foreach ($allUsers as $index => $user) {
    if (isset($pompes[$index])) {
        // Vérifier si le service existe déjà
        $existing = \App\Models\IndexPompe::where('pompiste_id', $user->id)
            ->whereDate('date_service', today())
            ->where('statut', 'en_cours')
            ->first();

        if ($existing) {
            echo "⚠️  {$user->name} a déjà un service\n";
            continue;
        }

        \App\Models\IndexPompe::create([
            'pompe_id' => $pompes[$index]->id,
            'pompiste_id' => $user->id,
            'equipe_id' => $equipe->id,
            'date_service' => today(),
            'heure_debut' => now()->subHours($index)->format('H:i:s'),
            'index_debut' => rand(10000, 50000) + rand(0, 999) / 1000,
            'statut' => 'en_cours',
            'created_by' => 1,
        ]);

        echo "✅ Service: {$user->name} → {$pompes[$index]->nom}\n";
    }
}

// Afficher le résultat final
echo "\n=== RÉSUMÉ FINAL ===\n";
$services = \App\Models\IndexPompe::whereDate('date_service', today())
    ->with(['pompiste', 'pompe', 'equipe'])
    ->where('statut', 'en_cours')
    ->get();

echo "Services en cours aujourd'hui: {$services->count()}\n";
foreach ($services as $service) {
    echo "- {$service->pompiste->name} sur {$service->pompe->nom} (Équipe: {$service->equipe->nom})\n";
}

echo "\n🎯 Maintenant allez sur la page Index et cliquez sur 'Clôture Rapide' !\n";

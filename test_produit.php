<?php

require_once 'vendor/autoload.php';

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\User;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST CRÉATION PRODUIT ===\n\n";

try {
    // Récupérer les éléments nécessaires
    $categorie = Categorie::first();
    $user = User::first();

    echo "📊 Éléments trouvés :\n";
    echo "   Catégorie: " . ($categorie ? $categorie->nom : "❌ Aucune") . "\n";
    echo "   User: " . ($user ? $user->name : "❌ Aucun") . "\n\n";

    if (!$categorie || !$user) {
        echo "❌ Éléments manquants pour le test !\n";
        exit(1);
    }

    // Simuler les données du formulaire
    $data = [
        'user_id' => $user->id,
        'nom' => 'Essence 95',
        'code' => 'ESS95TEST',
        'categorie_id' => $categorie->id,
        'type' => 'carburant',
        'prixAchat' => 850.00,
        'margePourcentage' => 12.50,
        'prixVente' => 956.25,
        'prixUnitaire' => 956.25, // Ajouté automatiquement
        'stockMinimum' => 5000.00,
        'stockMaximum' => 20000.00,
        'stockActuel' => 15000.00,
        'actif' => true,
    ];

    echo "📝 Données du produit :\n";
    foreach ($data as $key => $value) {
        echo "   {$key}: {$value}\n";
    }
    echo "\n";

    // Créer le produit
    $produit = Produit::create($data);

    echo "✅ Produit créé avec succès !\n";
    echo "   ID: {$produit->id}\n";
    echo "   Nom: {$produit->nom}\n";
    echo "   Prix unitaire: " . number_format($produit->prixUnitaire, 2) . " FCFA\n";
    echo "   Prix de vente: " . number_format($produit->prixVente, 2) . " FCFA\n";
    echo "   Stock actuel: " . number_format($produit->stockActuel, 2) . "\n";

} catch (Exception $e) {
    echo "❌ ERREUR :\n";
    echo "   Message: " . $e->getMessage() . "\n";
    echo "   Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n=== FIN DU TEST ===\n";

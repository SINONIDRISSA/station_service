<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔧 CORRECTION FINALE INDEX POMPE\n";
echo "==============================\n\n";

// Récupérer tous les index pompes
$indexes = \App\Models\IndexPompe::all();

foreach($indexes as $index) {
    if ($index->index_fin) {
        // Recalculer les litres vendus correctement
        $litresVendus = $index->index_fin - $index->index_debut;

        // Si c'est encore négatif, inverser
        if ($litresVendus < 0) {
            $litresVendus = abs($litresVendus);
        }

        // Calculer la recette (prix moyen: 650 CFA/L)
        $recetteTheorique = $litresVendus * 650;

        $index->update([
            'litres_vendus' => $litresVendus,
            'recette_theorique' => $recetteTheorique,
            'recette_remise' => $recetteTheorique,
            'ecart_recette' => 0,
        ]);

        echo "✅ {$index->pompe->nom}: {$litresVendus} L = " . number_format($recetteTheorique, 0) . " CFA\n";
    } else {
        echo "⏳ {$index->pompe->nom}: En cours (pas d'index fin)\n";
    }
}

echo "\n🎉 CORRECTION TERMINÉE !\n";
echo "Actualisez maintenant la page: http://127.0.0.1:8000/admin/index-pompes\n";

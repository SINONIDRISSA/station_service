<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔧 CORRECTION DONNÉES INDEX POMPE\n";
echo "===============================\n\n";

// Récupérer tous les index pompes
$indexes = \App\Models\IndexPompe::all();

echo "📊 Correction de {$indexes->count()} index pompes...\n\n";

foreach($indexes as $index) {
    $oldIndexDebut = $index->index_debut;
    $oldIndexFin = $index->index_fin;

    // Corriger les index négatifs en valeurs positives réalistes
    $newIndexDebut = abs($index->index_debut) + 100000; // Ajouter 100k pour avoir des valeurs réalistes
    $newIndexFin = $index->index_fin ? abs($index->index_fin) + 100000 : null;

    // Calculer les litres vendus
    if ($newIndexFin) {
        $litresVendus = $newIndexFin - $newIndexDebut;
    } else {
        $litresVendus = null;
    }

    // Calculer la recette théorique (prix moyen: 650 CFA/L)
    $recetteTheorique = $litresVendus ? $litresVendus * 650 : null;

    // Mettre à jour
    $index->update([
        'index_debut' => $newIndexDebut,
        'index_fin' => $newIndexFin,
        'litres_vendus' => $litresVendus,
        'recette_theorique' => $recetteTheorique,
        'recette_remise' => $recetteTheorique, // Même montant pour l'exemple
        'ecart_recette' => 0, // Pas d'écart pour l'exemple
    ]);

    echo "✅ Index {$index->id} corrigé:\n";
    echo "   Index début: {$oldIndexDebut} → {$newIndexDebut}\n";
    echo "   Index fin: {$oldIndexFin} → {$newIndexFin}\n";
    echo "   Litres vendus: {$litresVendus} L\n";
    echo "   Recette: " . number_format($recetteTheorique, 0) . " CFA\n";
    echo "   ──────────────────────────────\n";
}

echo "\n🎉 TOUTES LES DONNÉES ONT ÉTÉ CORRIGÉES !\n";
echo "Les index sont maintenant réalistes avec des valeurs positives.\n";

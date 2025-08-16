<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== COLONNES DE LA TABLE INDEX_POMPES ===\n\n";

try {
    // Méthode 1: Utiliser Schema pour obtenir les colonnes
    echo "📋 STRUCTURE DE LA TABLE :\n";
    $columns = Schema::getColumnListing('index_pompes');

    foreach ($columns as $index => $column) {
        echo sprintf("   %2d. %s\n", $index + 1, $column);
    }

    echo "\n📊 DÉTAILS DES COLONNES :\n";

    // Méthode 2: Requête SQL pour obtenir plus de détails
    $columnDetails = DB::select("DESCRIBE index_pompes");

    foreach ($columnDetails as $detail) {
        $nullable = $detail->Null === 'YES' ? 'NULL' : 'NOT NULL';
        $default = $detail->Default ? "DEFAULT: {$detail->Default}" : '';
        $extra = $detail->Extra ? "({$detail->Extra})" : '';

        echo sprintf("   %-25s | %-20s | %-10s | %s %s\n",
            $detail->Field,
            $detail->Type,
            $nullable,
            $default,
            $extra
        );
    }

    echo "\n🔍 EXEMPLE DE DONNÉES :\n";
    $sample = DB::table('index_pompes')
        ->select([
            'id', 'pompe_id', 'pompiste_id', 'equipe_id',
            'date_service', 'heure_debut', 'heure_fin',
            'index_debut', 'index_fin', 'statut',
            'statut_validation', 'created_at'
        ])
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();

    foreach ($sample as $record) {
        echo "   🔸 ID: " . substr($record->id, 0, 8) . "...\n";
        echo "     Pompe: {$record->pompe_id}\n";
        echo "     Équipe: {$record->equipe_id}\n";
        echo "     Date: {$record->date_service}\n";
        echo "     Index: {$record->index_debut} → " . ($record->index_fin ?? 'En cours') . "\n";
        echo "     Statut: {$record->statut}\n";
        echo "     Validation: " . ($record->statut_validation ?? 'Non défini') . "\n";
        echo "     ─────────────────────────\n";
    }

    echo "\n📈 STATISTIQUES :\n";
    $stats = DB::table('index_pompes')
        ->selectRaw('
            COUNT(*) as total_services,
            COUNT(CASE WHEN statut = "en_cours" THEN 1 END) as en_cours,
            COUNT(CASE WHEN statut = "termine" THEN 1 END) as termines,
            COUNT(CASE WHEN statut_validation = "valide" THEN 1 END) as valides,
            COUNT(CASE WHEN equipe_id IS NOT NULL THEN 1 END) as avec_equipe
        ')
        ->first();

    echo "   📊 Total services: {$stats->total_services}\n";
    echo "   🟡 En cours: {$stats->en_cours}\n";
    echo "   🟢 Terminés: {$stats->termines}\n";
    echo "   ✅ Validés: {$stats->valides}\n";
    echo "   👥 Avec équipe: {$stats->avec_equipe}\n";

} catch (Exception $e) {
    echo "❌ ERREUR :\n";
    echo "   Message: " . $e->getMessage() . "\n";
    echo "   Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n=== FIN DE L'ANALYSE ===\n";

<?php

require_once 'vendor/autoload.php';

use App\Models\Vente;
use App\Models\IndexPompe;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VÉRIFICATION RELATION VENTE ↔ INDEX_POMPE ===\n\n";

// Vérifier si les ventes ont bien un index_pompe_id
$vente = Vente::with(['indexPompe.pompe', 'indexPompe.pompiste'])->first();

if ($vente) {
    echo "✅ VENTE TROUVÉE :\n";
    echo "   ID Vente: " . substr($vente->id, 0, 8) . "...\n";
    echo "   Montant: " . number_format($vente->montant_total, 0) . " FCFA\n";
    echo "   Quantité: " . number_format($vente->quantite, 1) . " L\n";
    
    if ($vente->indexPompe) {
        echo "\n✅ SERVICE ASSOCIÉ :\n";
        echo "   Service ID: " . substr($vente->indexPompe->id, 0, 8) . "...\n";
        echo "   Pompe: " . $vente->indexPompe->pompe->nom . "\n";
        echo "   Date: " . $vente->indexPompe->date_service . "\n";
        echo "   Pompiste: " . $vente->indexPompe->pompiste->name . "\n";
        echo "   Statut service: " . $vente->indexPompe->statut . "\n";
    } else {
        echo "\n❌ PAS DE SERVICE ASSOCIÉ !\n";
    }
} else {
    echo "❌ Aucune vente trouvée\n";
}

echo "\n" . str_repeat("-", 50) . "\n";

// Vérifier l'inverse : un service et ses ventes
$service = IndexPompe::with(['ventes', 'pompe'])->whereHas('ventes')->first();

if ($service) {
    echo "\n✅ SERVICE AVEC VENTES :\n";
    echo "   Service: {$service->pompe->nom} le {$service->date_service}\n";
    echo "   Nombre de ventes: " . $service->ventes->count() . "\n";
    echo "   Total ventes: " . number_format($service->ventes->sum('montant_total'), 0) . " FCFA\n";
    echo "   Recette théorique: " . number_format($service->recette_theorique ?: 0, 0) . " FCFA\n";
    
    echo "\n   📋 DÉTAIL DES VENTES :\n";
    foreach ($service->ventes->take(3) as $index => $vente) {
        echo "      " . ($index + 1) . ". " . number_format($vente->quantite, 1) . "L = ";
        echo number_format($vente->montant_total, 0) . " FCFA (" . $vente->statut . ")\n";
    }
    
    if ($service->ventes->count() > 3) {
        echo "      ... et " . ($service->ventes->count() - 3) . " autres\n";
    }
} else {
    echo "\n❌ Aucun service avec ventes trouvé\n";
}

// Statistiques globales
echo "\n📊 STATISTIQUES GLOBALES :\n";
$stats = \Illuminate\Support\Facades\DB::table('ventes as v')
    ->leftJoin('index_pompes as ip', 'v.index_pompe_id', '=', 'ip.id')
    ->selectRaw('
        COUNT(v.id) as total_ventes,
        COUNT(ip.id) as ventes_avec_service,
        COUNT(CASE WHEN v.index_pompe_id IS NULL THEN 1 END) as ventes_orphelines
    ')
    ->first();

echo "   • Total ventes: {$stats->total_ventes}\n";
echo "   • Ventes liées à un service: {$stats->ventes_avec_service}\n";
echo "   • Ventes orphelines: {$stats->ventes_orphelines}\n";

if ($stats->ventes_orphelines > 0) {
    echo "\n⚠️  PROBLÈME: Il y a des ventes non liées à un service !\n";
} else {
    echo "\n✅ Toutes les ventes sont correctement liées !\n";
}

echo "\n=== FIN VÉRIFICATION ===\n";

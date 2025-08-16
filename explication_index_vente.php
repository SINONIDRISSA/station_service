<?php

require_once 'vendor/autoload.php';

use App\Models\IndexPompe;
use App\Models\Vente;
use App\Models\Pompe;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== EXPLICATION : INDEX_POMPES vs VENTES ===\n\n";

echo "🎯 CONCEPT FONDAMENTAL :\n";
echo "IndexPompe = SERVICE (une journée de travail sur une pompe)\n";
echo "Vente = TRANSACTION (un client qui achète du carburant)\n\n";

// Prenons un exemple concret
echo "📊 EXEMPLE CONCRET :\n\n";

$service = IndexPompe::with(['pompe', 'pompiste', 'equipe'])
    ->where('statut', 'termine')
    ->first();

if ($service) {
    echo "🏢 SERVICE DE LA POMPE :\n";
    echo "   Pompe : {$service->pompe->nom}\n";
    echo "   Pompiste : {$service->pompiste->name}\n";
    echo "   Date : {$service->date_service}\n";
    echo "   Début : {$service->heure_debut} (Index: " . number_format($service->index_debut, 0) . " L)\n";
    echo "   Fin : {$service->heure_fin} (Index: " . number_format($service->index_fin ?: 0, 0) . " L)\n";
    echo "   Litres vendus : " . number_format($service->litres_vendus ?: 0, 1) . " L\n";
    echo "   Recette théorique : " . number_format($service->recette_theorique ?: 0, 0) . " FCFA\n";
    echo "   Recette remise : " . number_format($service->recette_remise ?: 0, 0) . " FCFA\n";
    
    // Récupérer les ventes de ce service
    $ventes = Vente::where('index_pompe_id', $service->id)->get();
    
    echo "\n💰 VENTES DE CE SERVICE :\n";
    if ($ventes->count() > 0) {
        $totalVentes = 0;
        foreach ($ventes->take(5) as $index => $vente) {
            echo "   " . ($index + 1) . ". Client: " . ($vente->client_nom ?: 'Anonyme');
            echo " | " . number_format($vente->quantite, 1) . "L";
            echo " | " . number_format($vente->montant_total, 0) . " FCFA";
            echo " | " . $vente->statut . "\n";
            $totalVentes += $vente->montant_total;
        }
        
        if ($ventes->count() > 5) {
            echo "   ... et " . ($ventes->count() - 5) . " autres ventes\n";
        }
        
        echo "\n   📊 RÉCAPITULATIF DES VENTES :\n";
        echo "   • Nombre de ventes : " . $ventes->count() . "\n";
        echo "   • Total ventes : " . number_format($ventes->sum('montant_total'), 0) . " FCFA\n";
        echo "   • Moyenne par vente : " . number_format($ventes->avg('montant_total'), 0) . " FCFA\n";
        
        // Comparaison avec le service
        echo "\n🔍 COHÉRENCE COMPTABLE :\n";
        echo "   • Recette théorique (service) : " . number_format($service->recette_theorique ?: 0, 0) . " FCFA\n";
        echo "   • Total ventes réelles : " . number_format($ventes->sum('montant_total'), 0) . " FCFA\n";
        $ecart = ($service->recette_theorique ?: 0) - $ventes->sum('montant_total');
        echo "   • Écart : " . number_format($ecart, 0) . " FCFA\n";
        
    } else {
        echo "   ❌ Aucune vente enregistrée pour ce service\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "💡 EXPLICATION DÉTAILLÉE :\n\n";

echo "1️⃣ INDEX_POMPE (Le SERVICE) :\n";
echo "   • C'est comme un 'shift' de travail\n";
echo "   • Un pompiste ouvre une pompe le matin\n";
echo "   • Il note l'index du compteur (ex: 100,000 L)\n";
echo "   • Toute la journée, des clients viennent acheter\n";
echo "   • Le soir, il note l'index final (ex: 100,500 L)\n";
echo "   • Différence = 500 L vendus dans la journée\n";
echo "   • Il remet l'argent encaissé au gérant\n\n";

echo "2️⃣ VENTE (Les TRANSACTIONS) :\n";
echo "   • Chaque fois qu'un client achète = 1 vente\n";
echo "   • Client 1: 20L = 20,000 FCFA\n";
echo "   • Client 2: 15L = 15,000 FCFA\n";
echo "   • Client 3: 30L = 30,000 FCFA\n";
echo "   • ... et ainsi de suite\n";
echo "   • Total théorique = somme de toutes les ventes\n\n";

echo "🔗 RELATION :\n";
echo "   INDEX_POMPE ←─ HAS MANY ─→ VENTES\n";
echo "   (1 service)              (multiple transactions)\n\n";

echo "🧮 CALCULS AUTOMATIQUES :\n";
echo "   • Litres vendus = Index fin - Index début\n";
echo "   • Recette théorique = Σ(toutes les ventes)\n";
echo "   • Écart = Recette remise - Recette théorique\n\n";

echo "🎯 POURQUOI CETTE LOGIQUE ?\n";
echo "   • CONTRÔLE : Vérifier que tout l'argent est là\n";
echo "   • SÉCURITÉ : Éviter les vols ou erreurs\n";
echo "   • COMPTABILITÉ : Traçabilité complète\n";
echo "   • GESTION : Savoir qui vend quoi, quand\n\n";

echo "⚠️ PROBLÈMES POSSIBLES :\n";
echo "   • Vente oubliée → Recette théorique < Recette remise\n";
echo "   • Erreur de frappe → Écart dans les calculs\n";
echo "   • Vol → Recette remise < Recette théorique\n";
echo "   • Erreur compteur → Litres incohérents\n\n";

echo "✅ VALIDATION AUTOMATIQUE :\n";
echo "   • Si écart ≤ 50 FCFA → OK automatique\n";
echo "   • Si écart > 50 FCFA → Vérification manuelle\n";

echo "\n=== FIN DE L'EXPLICATION ===\n";

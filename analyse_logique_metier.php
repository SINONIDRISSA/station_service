<?php

require_once 'vendor/autoload.php';

use App\Models\IndexPompe;
use App\Models\Pompe;
use App\Models\User;
use App\Models\Equipe;
use App\Models\Vente;
use App\Models\Produit;
use App\Models\Cuve;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ANALYSE DE LA LOGIQUE MÉTIER ===\n\n";

echo "🏗️ ARCHITECTURE DU SYSTÈME :\n\n";

// 1. Structure organisationnelle
echo "👥 1. STRUCTURE ORGANISATIONNELLE :\n";
$users = \App\Models\User::select('type_utilisateur')->distinct()->get();
$equipes = \App\Models\Equipe::count();
echo "   • Types d'utilisateurs : " . $users->pluck('type_utilisateur')->implode(', ') . "\n";
echo "   • Nombre d'équipes : {$equipes}\n";

// 2. Infrastructure physique
echo "\n⛽ 2. INFRASTRUCTURE PHYSIQUE :\n";
$pompes = \App\Models\Pompe::count();
$cuves = \App\Models\Cuve::count();
$produits = \App\Models\Produit::count();
echo "   • Pompes installées : {$pompes}\n";
echo "   • Cuves de stockage : {$cuves}\n";
echo "   • Produits en catalogue : {$produits}\n";

// 3. Processus opérationnels
echo "\n🔄 3. PROCESSUS OPÉRATIONNELS :\n";

echo "\n   📋 A. CYCLE DE SERVICE D'UNE POMPE :\n";
$service_exemple = \App\Models\IndexPompe::with(['pompe', 'pompiste', 'equipe'])
    ->orderBy('created_at', 'desc')
    ->first();

if ($service_exemple) {
    echo "      Exemple du dernier service :\n";
    echo "      ├─ Pompe : {$service_exemple->pompe->nom}\n";
    echo "      ├─ Pompiste : {$service_exemple->pompiste->name}\n";
    echo "      ├─ Équipe : {$service_exemple->equipe->nom}\n";
    echo "      ├─ Début : {$service_exemple->date_service} à {$service_exemple->heure_debut}\n";
    echo "      ├─ Index début : " . number_format($service_exemple->index_debut, 0) . " L\n";
    echo "      ├─ Statut : {$service_exemple->statut}\n";
    echo "      └─ Validation : {$service_exemple->statut_validation}\n";
}

echo "\n   💰 B. GESTION FINANCIÈRE :\n";
$ventes = \App\Models\Vente::selectRaw('
    COUNT(*) as total_ventes,
    SUM(montant_total) as ca_total,
    AVG(montant_total) as ticket_moyen,
    COUNT(CASE WHEN statut = "validee" THEN 1 END) as ventes_validees
')->first();

echo "      ├─ Total ventes : {$ventes->total_ventes}\n";
echo "      ├─ CA total : " . number_format($ventes->ca_total, 0) . " FCFA\n";
echo "      ├─ Ticket moyen : " . number_format($ventes->ticket_moyen, 0) . " FCFA\n";
echo "      └─ Ventes validées : {$ventes->ventes_validees}\n";

echo "\n   🔍 C. CONTRÔLE ET VALIDATION :\n";
$controles = \App\Models\IndexPompe::selectRaw('
    COUNT(CASE WHEN statut_validation = "valide" THEN 1 END) as valides,
    COUNT(CASE WHEN statut_validation = "en_attente" THEN 1 END) as en_attente,
    COUNT(CASE WHEN ecart_valide = 1 THEN 1 END) as ecarts_ok,
    COUNT(CASE WHEN controle_effectue = 1 THEN 1 END) as controles_faits
')->first();

echo "      ├─ Services validés : {$controles->valides}\n";
echo "      ├─ En attente validation : {$controles->en_attente}\n";
echo "      ├─ Écarts dans tolérance : {$controles->ecarts_ok}\n";
echo "      └─ Contrôles effectués : {$controles->controles_faits}\n";

echo "\n🎯 4. FLUX DE DONNÉES :\n\n";

echo "   📊 WORKFLOW PRINCIPAL :\n";
echo "   ┌─────────────────┐\n";
echo "   │  1. OUVERTURE   │ → Pompiste + Équipe + Index début\n";
echo "   │     SERVICE     │\n";
echo "   └─────────────────┘\n";
echo "           │\n";
echo "   ┌─────────────────┐\n";
echo "   │  2. VENTES      │ → Clients + Produits + Paiements\n";
echo "   │     JOURNÉE     │\n";
echo "   └─────────────────┘\n";
echo "           │\n";
echo "   ┌─────────────────┐\n";
echo "   │  3. CLÔTURE     │ → Index fin + Recette remise\n";
echo "   │     SERVICE     │\n";
echo "   └─────────────────┘\n";
echo "           │\n";
echo "   ┌─────────────────┐\n";
echo "   │  4. VALIDATION  │ → Calculs + Contrôle écarts\n";
echo "   │     ADMIN       │\n";
echo "   └─────────────────┘\n";

echo "\n🔗 5. RELATIONS CLÉS :\n\n";

// Relations principales
echo "   📋 MODÈLE DE DONNÉES :\n";
echo "   \n";
echo "   USER ──┬── EQUIPE (chef_equipe_id)\n";
echo "          │\n";
echo "          ├── INDEX_POMPE (pompiste_id, validateur_id)\n";
echo "          │\n";
echo "          └── VENTE (vendeur_id)\n";
echo "   \n";
echo "   POMPE ─── INDEX_POMPE ─── VENTE\n";
echo "                │\n";
echo "                └─── EQUIPE\n";
echo "   \n";
echo "   PRODUIT ──┬── CUVE ─── POMPE\n";
echo "             │\n";
echo "             └── VENTE\n";

echo "\n⚙️ 6. RÈGLES MÉTIER :\n\n";

echo "   🎯 VALIDATION AUTOMATIQUE :\n";
echo "   • Écart autorisé : 50 FCFA par défaut\n";
echo "   • Validation auto si écart ≤ tolérance\n";
echo "   • Contrôle manuel si écart > tolérance\n";
echo "   \n";
echo "   📈 CALCULS AUTOMATIQUES :\n";
echo "   • Litres vendus = Index fin - Index début\n";
echo "   • Recette théorique = Σ(ventes validées)\n";
echo "   • Écart = Recette remise - Recette théorique\n";
echo "   \n";
echo "   🔒 SÉCURITÉ :\n";
echo "   • Un service par pompe par jour\n";
echo "   • Validation requise avant clôture définitive\n";
echo "   • Traçabilité complète des actions\n";

echo "\n=== FIN DE L'ANALYSE ===\n";

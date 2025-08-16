<?php
// Test simple du calcul automatique
// Index début: 1450.750
// Index fin: 1550
// Prix: 850 CFA/L

$indexDebut = 1450.750;
$indexFin = 1550;
$prix = 850;

$litres = round($indexFin - $indexDebut, 3);
$recetteTheorique = round($litres * $prix);

echo "=== TEST CALCUL AUTOMATIQUE ===\n";
echo "Index début: $indexDebut L\n";
echo "Index fin: $indexFin L\n";
echo "Prix: $prix CFA/L\n";
echo "---\n";
echo "Litres vendus: $litres L\n";
echo "Recette théorique: " . number_format($recetteTheorique, 0, ',', ' ') . " CFA\n";
echo "---\n";
echo "Avec argent remis 80000 CFA:\n";
$argent = 80000;
$ecart = $recetteTheorique - $argent;
echo "Écart: " . number_format($ecart, 0, ',', ' ') . " CFA\n";

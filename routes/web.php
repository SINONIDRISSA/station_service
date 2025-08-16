<?php

use Illuminate\Support\Facades\Route;
use App\Models\RapportJournalier;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rapport/{rapport}/pdf', function (RapportJournalier $rapport) {
    // Pour l'instant, retournons une réponse simple
    // Plus tard, nous pouvons intégrer une bibliothèque PDF comme TCPDF ou DomPDF

    $html = "
    <h1>Rapport Journalier</h1>
    <p><strong>Numéro:</strong> {$rapport->numero_rapport}</p>
    <p><strong>Date:</strong> {$rapport->date_rapport->format('d/m/Y')}</p>
    <p><strong>Caisse:</strong> {$rapport->caisse->nom}</p>
    <p><strong>Solde d'ouverture:</strong> " . number_format($rapport->solde_ouverture, 0, ',', ' ') . " FCFA</p>
    <p><strong>Solde de fermeture:</strong> " . number_format($rapport->solde_fermeture, 0, ',', ' ') . " FCFA</p>
    <p><strong>Total recettes:</strong> " . number_format($rapport->total_recettes, 0, ',', ' ') . " FCFA</p>
    <p><strong>Total dépenses:</strong> " . number_format($rapport->total_depenses, 0, ',', ' ') . " FCFA</p>
    <p><strong>Écart:</strong> " . number_format($rapport->ecart, 0, ',', ' ') . " FCFA</p>
    <p><strong>Statut:</strong> " . ucfirst($rapport->statut) . "</p>
    ";

    if ($rapport->observations) {
        $html .= "<p><strong>Observations:</strong> {$rapport->observations}</p>";
    }

    return response($html)
        ->header('Content-Type', 'text/html; charset=UTF-8');
})->name('rapport.pdf');

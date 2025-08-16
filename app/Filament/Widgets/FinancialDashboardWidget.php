<?php

namespace App\Filament\Widgets;

use App\Models\Caisse;
use App\Models\TransfertFond;
use App\Models\MouvementCaisse;
use App\Models\RapportJournalier;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class FinancialDashboardWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    // Désactiver le polling automatique
    protected static ?string $pollingInterval = null;

    public function getPollingInterval(): ?string
    {
        return null; // Pas de mise à jour automatique
    }

    protected function getStats(): array
    {
        // Calculs des métriques financières
        $totalCaisses = Caisse::active()->sum('solde_actuel');
        $transfertsEnAttente = TransfertFond::where('statut', 'en_attente')->count();
        $mouvementsAujourdhui = MouvementCaisse::whereDate('created_at', today())->count();
        $rapportsNonValides = RapportJournalier::whereIn('statut', ['brouillon', 'etabli'])->count();

        $entreesAujourdui = MouvementCaisse::where('type_mouvement', 'entree')
            ->whereDate('created_at', today())
            ->sum('montant');

        $sortiesAujourdui = MouvementCaisse::where('type_mouvement', 'sortie')
            ->whereDate('created_at', today())
            ->sum('montant');

        return [
            Stat::make('Total en Caisses', number_format($totalCaisses, 0, ',', ' ') . ' FCFA')
                ->description('Solde total de toutes les caisses')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Entrées Aujourd\'hui', number_format($entreesAujourdui, 0, ',', ' ') . ' FCFA')
                ->description('Total des entrées du jour')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Sorties Aujourd\'hui', number_format($sortiesAujourdui, 0, ',', ' ') . ' FCFA')
                ->description('Total des sorties du jour')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('Transferts en Attente', $transfertsEnAttente)
                ->description('Transferts nécessitant une autorisation')
                ->descriptionIcon('heroicon-m-clock')
                ->color($transfertsEnAttente > 0 ? 'warning' : 'success'),

            Stat::make('Mouvements Aujourd\'hui', $mouvementsAujourdhui)
                ->description('Nombre de mouvements enregistrés')
                ->descriptionIcon('heroicon-m-arrows-right-left')
                ->color('info'),

            Stat::make('Rapports à Valider', $rapportsNonValides)
                ->description('Rapports journaliers en attente')
                ->descriptionIcon('heroicon-m-document-text')
                ->color($rapportsNonValides > 0 ? 'warning' : 'success'),
        ];
    }
}

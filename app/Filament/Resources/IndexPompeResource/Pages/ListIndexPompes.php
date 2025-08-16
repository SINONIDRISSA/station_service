<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIndexPompes extends ListRecords
{
    protected static string $resource = IndexPompeResource::class;

    protected function getHeaderActions(): array
    {
        $servicesEnCours = \App\Models\IndexPompe::where('statut', 'en_cours')
            ->whereDate('date_service', today())->count();

        return [
            Actions\CreateAction::make()
                ->label('Nouveau Service'),

            Actions\Action::make('cloture-rapide')
                ->label($servicesEnCours > 0 ? "🔒 Clôture Rapide ({$servicesEnCours})" : '🔒 Clôture Rapide')
                ->color($servicesEnCours > 0 ? 'warning' : 'gray')
                ->icon('heroicon-o-clock')
                ->url(fn (): string => static::$resource::getUrl('cloture-rapide'))
                ->tooltip($servicesEnCours === 0 ? 'Aucun service en cours aujourd\'hui' : "{$servicesEnCours} service(s) à clôturer"),
        ];
    }
}

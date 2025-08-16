<?php

namespace App\Filament\Resources\CaisseResource\Pages;

use App\Filament\Resources\CaisseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewCaisse extends ViewRecord
{
    protected static string $resource = CaisseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            
            Actions\Action::make('mettre_a_jour_solde')
                ->label('Mettre à jour le solde')
                ->icon('heroicon-o-calculator')
                ->color('info')
                ->action(function () {
                    $this->record->mettreAJourSolde();
                    $this->record->refresh();
                    \Filament\Notifications\Notification::make()
                        ->title('Solde mis à jour avec succès')
                        ->success()
                        ->send();
                }),

            Actions\Action::make('generer_rapport')
                ->label('Générer un rapport')
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->action(function () {
                    $rapport = $this->record->genererRapportJournalier();
                    \Filament\Notifications\Notification::make()
                        ->title('Rapport journalier généré')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informations Générales')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('nom')
                                    ->label('Nom de la Caisse'),
                                
                                Infolists\Components\TextEntry::make('type_libelle')
                                    ->label('Type de Caisse')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'Caisse Principale' => 'success',
                                        'Caisse Secondaire' => 'info',
                                        'Coffre-fort' => 'warning',
                                        'Tiroir-caisse' => 'secondary',
                                        default => 'secondary',
                                    }),
                            ]),

                        Infolists\Components\TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('localisation')
                                    ->label('Localisation'),
                                
                                Infolists\Components\TextEntry::make('responsable.name')
                                    ->label('Responsable'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Situation Financière')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('solde_initial')
                                    ->label('Solde Initial')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('solde_actuel')
                                    ->label('Solde Actuel')
                                    ->numeric(2)
                                    ->suffix(' FCFA')
                                    ->badge()
                                    ->color(fn($record): string => $record->statut_couleur),

                                Infolists\Components\TextEntry::make('statut_libelle')
                                    ->label('Statut')
                                    ->badge()
                                    ->color(fn($record): string => $record->statut_couleur),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('limite_maximale')
                                    ->label('Limite Maximale')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('seuil_alerte')
                                    ->label('Seuil d\'Alerte')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Configuration et État')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\IconEntry::make('active')
                                    ->label('Caisse Active')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),

                                Infolists\Components\TextEntry::make('derniere_verification')
                                    ->label('Dernière Vérification')
                                    ->dateTime(),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Créée le')
                                    ->dateTime(),
                            ]),
                    ]),
            ]);
    }
}

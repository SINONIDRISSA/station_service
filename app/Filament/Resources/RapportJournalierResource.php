<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RapportJournalierResource\Pages;
use App\Models\RapportJournalier;
use App\Models\Caisse;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class RapportJournalierResource extends Resource
{
    protected static ?string $model = RapportJournalier::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Rapports Journaliers';

    protected static ?string $pluralModelLabel = 'Rapports Journaliers';

    protected static ?string $modelLabel = 'Rapport Journalier';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du Rapport')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('caisse_id')
                                    ->label('Caisse')
                                    ->options(Caisse::active()->pluck('nom', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\DatePicker::make('date_rapport')
                                    ->label('Date du Rapport')
                                    ->required()
                                    ->default(today()),

                                Forms\Components\Select::make('periode')
                                    ->label('Période')
                                    ->options([
                                        'matin' => 'Matin (06h-14h)',
                                        'apres_midi' => 'Après-midi (14h-22h)',
                                        'nuit' => 'Nuit (22h-06h)',
                                        'journee_complete' => 'Journée Complète',
                                    ])
                                    ->default('journee_complete')
                                    ->required(),
                            ]),
                    ]),

                Forms\Components\Section::make('Soldes et Montants')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('solde_ouverture')
                                    ->label('Solde d\'Ouverture')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required(),

                                Forms\Components\TextInput::make('solde_fermeture')
                                    ->label('Solde de Fermeture')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required(),

                                Forms\Components\TextInput::make('solde_theorique')
                                    ->label('Solde Théorique')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('total_entrees')
                                    ->label('Total Entrées')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(false),

                                Forms\Components\TextInput::make('total_sorties')
                                    ->label('Total Sorties')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(false),

                                Forms\Components\TextInput::make('ecart')
                                    ->label('Écart')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),
                    ]),

                Forms\Components\Section::make('Détails par Mode de Paiement')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('especes')
                                    ->label('Espèces')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0),

                                Forms\Components\TextInput::make('carte_bancaire')
                                    ->label('Carte Bancaire')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0),

                                Forms\Components\TextInput::make('mobile_money')
                                    ->label('Mobile Money')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('cheques')
                                    ->label('Chèques')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0),

                                Forms\Components\TextInput::make('virements')
                                    ->label('Virements')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0),
                            ]),
                    ]),

                Forms\Components\Section::make('Observations et Validation')
                    ->schema([
                        Forms\Components\Textarea::make('observations')
                            ->label('Observations')
                            ->rows(3)
                            ->placeholder('Observations particulières, anomalies détectées...'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('etabli_par')
                                    ->label('Établi par')
                                    ->options(User::pluck('name', 'id'))
                                    ->default(fn() => Auth::id())
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('verifie_par')
                                    ->label('Vérifié par')
                                    ->options(User::whereIn('type_utilisateur', ['gerant', 'comptable'])
                                        ->pluck('name', 'id'))
                                    ->searchable(),
                            ]),

                        Forms\Components\Select::make('statut')
                            ->label('Statut')
                            ->options([
                                'brouillon' => 'Brouillon',
                                'etabli' => 'Établi',
                                'verifie' => 'Vérifié',
                                'approuve' => 'Approuvé',
                                'rejete' => 'Rejeté',
                            ])
                            ->default('brouillon')
                            ->required(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_rapport')
                    ->label('N° Rapport')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('caisse.nom')
                    ->label('Caisse')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_rapport')
                    ->label('Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('periode_libelle')
                    ->label('Période')
                    ->badge(),

                Tables\Columns\TextColumn::make('solde_ouverture')
                    ->label('Ouverture')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('solde_fermeture')
                    ->label('Fermeture')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('ecart')
                    ->label('Écart')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->color(fn(RapportJournalier $record): string =>
                        $record->ecart == 0 ? 'success' : ($record->ecart > 0 ? 'warning' : 'danger')),

                Tables\Columns\TextColumn::make('statut_libelle')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(RapportJournalier $record): string => $record->statut_couleur),

                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'brouillon' => 'secondary',
                        'etabli' => 'warning',
                        'verifie' => 'info',
                        'approuve' => 'success',
                        'rejete' => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('etabliPar.name')
                    ->label('Établi par')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('caisse_id')
                    ->label('Caisse')
                    ->options(Caisse::pluck('nom', 'id')),

                SelectFilter::make('periode')
                    ->label('Période')
                    ->options([
                        'matin' => 'Matin',
                        'apres_midi' => 'Après-midi',
                        'nuit' => 'Nuit',
                        'journee_complete' => 'Journée Complète',
                    ]),

                Tables\Filters\TernaryFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'brouillon' => 'Brouillon',
                        'etabli' => 'Établi',
                        'verifie' => 'Vérifié',
                        'approuve' => 'Approuvé',
                        'rejete' => 'Rejeté',
                    ]),

                Tables\Filters\Filter::make('date_rapport')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Du'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date_rapport', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date_rapport', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn(RapportJournalier $record) => in_array($record->statut, ['brouillon', 'etabli'])),

                Tables\Actions\Action::make('calculer_totaux')
                    ->label('Recalculer')
                    ->icon('heroicon-o-calculator')
                    ->color('info')
                    ->action(function (RapportJournalier $record) {
                        $record->calculerTotaux();
                        \Filament\Notifications\Notification::make()
                            ->title('Totaux recalculés')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('valider')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn(RapportJournalier $record) => in_array($record->statut, ['etabli', 'verifie']) &&
                        in_array(Auth::user()?->type_utilisateur, ['gerant', 'comptable']))
                    ->action(function (RapportJournalier $record) {
                        $record->approuver(Auth::user());
                        \Filament\Notifications\Notification::make()
                            ->title('Rapport validé')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('generer_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('secondary')
                    ->url(fn(RapportJournalier $record): string => route('rapport.pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date_rapport', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRapportJournaliers::route('/'),
            'create' => Pages\CreateRapportJournalier::route('/create'),
            'edit' => Pages\EditRapportJournalier::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $attente = static::getModel()::whereIn('statut', ['brouillon', 'etabli'])->count();
        $alertes = static::getModel()::whereRaw('ABS(ecart) > 1000')->count();
        return ($attente + $alertes) ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

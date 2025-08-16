<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransfertFondResource\Pages;
use App\Models\TransfertFond;
use App\Models\Caisse;
use App\Models\Banque;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Filters\SelectFilter;

class TransfertFondResource extends Resource
{
    protected static ?string $model = TransfertFond::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-right-circle';

    protected static ?string $navigationLabel = 'Transferts de Fonds';

    protected static ?string $pluralModelLabel = 'Transferts de Fonds';

    protected static ?string $modelLabel = 'Transfert de Fond';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du Transfert')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('caisse_source_id')
                                    ->label('Caisse d\'Origine')
                                    ->options(Caisse::active()->pluck('nom', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('banque_destination_id')
                                    ->label('Banque de Destination')
                                    ->options(Banque::pluck('nom', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\TextInput::make('montant')
                                    ->label('Montant')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required()
                                    ->minValue(1),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('type_transfert')
                                    ->label('Type de Transfert')
                                    ->options([
                                        'versement' => 'Versement en Banque',
                                        'retrait' => 'Retrait de Banque',
                                        'depot_coffre' => 'Dépôt au Coffre',
                                        'retrait_coffre' => 'Retrait du Coffre',
                                    ])
                                    ->required(),

                                Forms\Components\Select::make('motif')
                                    ->label('Motif')
                                    ->options([
                                        'excedent_caisse' => 'Excédent de Caisse',
                                        'approvisionnement' => 'Approvisionnement',
                                        'securisation' => 'Sécurisation des Fonds',
                                        'operation_bancaire' => 'Opération Bancaire',
                                        'autre' => 'Autre',
                                    ])
                                    ->required(),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->placeholder('Description détaillée du transfert'),

                        Forms\Components\TextInput::make('reference_externe')
                            ->label('Référence Externe')
                            ->placeholder('Numéro de bordereau ou référence bancaire'),
                    ]),

                Forms\Components\Section::make('Autorisation et Planification')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('demande_par')
                                    ->label('Demandeur')
                                    ->options(User::pluck('name', 'id'))
                                    ->default(fn() => Auth::id())
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('autorise_par')
                                    ->label('Autorisateur')
                                    ->options(User::whereIn('type_utilisateur', ['gerant', 'directeur'])
                                        ->pluck('name', 'id'))
                                    ->searchable(),
                            ]),

                        Forms\Components\DateTimePicker::make('date_execution_prevue')
                            ->label('Date d\'Exécution Prévue')
                            ->default(now())
                            ->required(),

                        Forms\Components\Toggle::make('urgent')
                            ->label('Transfert Urgent')
                            ->helperText('Nécessite une attention immédiate'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_transfert')
                    ->label('N° Transfert')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('caisseSource.nom')
                    ->label('Caisse Origine')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('banqueDestination.nom')
                    ->label('Banque Destination')
                    ->searchable(),

                Tables\Columns\TextColumn::make('montant')
                    ->label('Montant')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->sortable(),

                Tables\Columns\TextColumn::make('statut_libelle')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(TransfertFond $record): string => $record->statut_couleur),

                Tables\Columns\TextColumn::make('type_libelle')
                    ->label('Type')
                    ->badge(),

                Tables\Columns\IconColumn::make('urgent')
                    ->label('Urgent')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('warning')
                    ->falseColor('secondary'),

                Tables\Columns\TextColumn::make('date_execution_prevue')
                    ->label('Prévue le')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('demandeurUser.name')
                    ->label('Demandeur')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->options([
                        'en_attente' => 'En Attente',
                        'autorise' => 'Autorisé',
                        'execute' => 'Exécuté',
                        'annule' => 'Annulé',
                    ]),

                SelectFilter::make('type_transfert')
                    ->label('Type')
                    ->options([
                        'versement' => 'Versement',
                        'retrait' => 'Retrait',
                        'depot_coffre' => 'Dépôt Coffre',
                        'retrait_coffre' => 'Retrait Coffre',
                    ]),

                Tables\Filters\TernaryFilter::make('urgent')
                    ->label('Urgent'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn(TransfertFond $record) => $record->statut === 'en_attente'),

                Tables\Actions\Action::make('autoriser')
                    ->label('Autoriser')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn(TransfertFond $record) => $record->statut === 'en_attente' &&
                        in_array(Auth::user()?->type_utilisateur, ['gerant', 'directeur']))
                    ->action(function (TransfertFond $record) {
                        $record->autoriser(Auth::user());
                        \Filament\Notifications\Notification::make()
                            ->title('Transfert autorisé')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('executer')
                    ->label('Exécuter')
                    ->icon('heroicon-o-arrow-right')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn(TransfertFond $record) => $record->statut === 'autorise')
                    ->action(function (TransfertFond $record) {
                        $record->executer(Auth::user());
                        \Filament\Notifications\Notification::make()
                            ->title('Transfert exécuté')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListTransfertFonds::route('/'),
            'create' => Pages\CreateTransfertFond::route('/create'),
            'edit' => Pages\EditTransfertFond::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('statut', 'en_attente')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

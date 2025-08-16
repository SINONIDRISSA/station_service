<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaisseResource\Pages;
use App\Models\Caisse;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class CaisseResource extends Resource
{
    protected static ?string $model = Caisse::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Caisses';

    protected static ?string $pluralModelLabel = 'Caisses';

    protected static ?string $modelLabel = 'Caisse';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Générales')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom de la Caisse')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ex: Caisse Principale'),

                                Forms\Components\Select::make('type_caisse')
                                    ->label('Type de Caisse')
                                    ->options([
                                        'principale' => 'Caisse Principale',
                                        'secondaire' => 'Caisse Secondaire',
                                        'coffre_fort' => 'Coffre-fort',
                                        'tiroir' => 'Tiroir-caisse',
                                    ])
                                    ->default('principale')
                                    ->required(),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->placeholder('Description détaillée de la caisse'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('localisation')
                                    ->label('Localisation')
                                    ->placeholder('Ex: Bureau Manager'),

                                Forms\Components\Select::make('responsable_id')
                                    ->label('Responsable')
                                    ->options(User::whereIn('type_utilisateur', ['gerant', 'caissier', 'comptable'])
                                        ->pluck('name', 'id'))
                                    ->searchable(),
                            ]),
                    ]),

                Forms\Components\Section::make('Configuration Financière')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('solde_initial')
                                    ->label('Solde Initial')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->default(0)
                                    ->required(),

                                Forms\Components\TextInput::make('limite_maximale')
                                    ->label('Limite Maximale')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->helperText('Montant maximum autorisé en caisse'),

                                Forms\Components\TextInput::make('seuil_alerte')
                                    ->label('Seuil d\'Alerte')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->helperText('Montant en dessous duquel une alerte est émise'),
                            ]),

                        Forms\Components\TextInput::make('solde_actuel')
                            ->label('Solde Actuel')
                            ->numeric()
                            ->suffix('FCFA')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Calculé automatiquement'),
                    ]),

                Forms\Components\Section::make('Configuration Avancée')
                    ->schema([
                        Forms\Components\Toggle::make('active')
                            ->label('Caisse Active')
                            ->default(true),

                        Forms\Components\DateTimePicker::make('derniere_verification')
                            ->label('Dernière Vérification')
                            ->helperText('Date de la dernière vérification physique'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('type_libelle')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Caisse Principale' => 'success',
                        'Caisse Secondaire' => 'info',
                        'Coffre-fort' => 'warning',
                        'Tiroir-caisse' => 'secondary',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('solde_actuel')
                    ->label('Solde Actuel')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->sortable()
                    ->color(fn(Caisse $record): string => $record->statut_couleur),

                Tables\Columns\TextColumn::make('statut_libelle')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(Caisse $record): string => $record->statut_couleur),

                Tables\Columns\TextColumn::make('responsable.name')
                    ->label('Responsable')
                    ->searchable(),

                Tables\Columns\TextColumn::make('localisation')
                    ->label('Localisation')
                    ->searchable(),

                Tables\Columns\IconColumn::make('active')
                    ->label('Active')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
                SelectFilter::make('type_caisse')
                    ->label('Type')
                    ->options([
                        'principale' => 'Caisse Principale',
                        'secondaire' => 'Caisse Secondaire',
                        'coffre_fort' => 'Coffre-fort',
                        'tiroir' => 'Tiroir-caisse',
                    ]),

                Tables\Filters\TernaryFilter::make('active')
                    ->label('Statut'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('mettre_a_jour_solde')
                    ->label('MAJ Solde')
                    ->icon('heroicon-o-calculator')
                    ->color('info')
                    ->action(function (Caisse $record) {
                        $record->mettreAJourSolde();
                        \Filament\Notifications\Notification::make()
                            ->title('Solde mis à jour')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nom');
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
            'index' => Pages\ListCaisses::route('/'),
            'create' => Pages\CreateCaisse::route('/create'),
            'view' => Pages\ViewCaisse::route('/{record}'),
            'edit' => Pages\EditCaisse::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $alertes = static::getModel()::active()
            ->where(function($query) {
                $query->whereRaw('solde_actuel > limite_maximale')
                      ->orWhereRaw('solde_actuel < seuil_alerte');
            })
            ->count();

        return $alertes > 0 ? (string) $alertes : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

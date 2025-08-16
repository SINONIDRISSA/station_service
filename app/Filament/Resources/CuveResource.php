<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CuveResource\Pages;
use App\Models\Cuve;
use App\Models\Produit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Support\Enums\FontWeight;

class CuveResource extends Resource
{
    protected static ?string $model = Cuve::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Cuves de Stockage';

    protected static ?string $modelLabel = 'Cuve';

    protected static ?string $pluralModelLabel = 'Cuves de Stockage';

    protected static ?string $navigationGroup = 'Gestion des Stocks & Distribution';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant']);
    }

    public static function canCreate(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant']);
    }

    public static function canEdit($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant']);
    }

    public static function canDelete($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(Auth::id()),

                Section::make('🏷️ Identification de la cuve')
                    ->description('Informations d\'identification et de classification')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom de la cuve')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Cuve Essence N°1'),

                                Forms\Components\TextInput::make('numero')
                                    ->label('Numéro de série')
                                    ->maxLength(255)
                                    ->placeholder('C-001'),
                            ]),
                    ]),

                Section::make('⛽ Produit et capacité')
                    ->description('Type de carburant et capacités de stockage')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('produit_id')
                                    ->label('Produit stocké')
                                    ->relationship('produit', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Sélectionnez le type de carburant stocké'),

                                Forms\Components\TextInput::make('capacite')
                                    ->label('Capacité totale (litres)')
                                    ->required()
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('50000'),
                            ]),
                    ]),

                Section::make('📊 Niveaux et alertes')
                    ->description('Gestion des niveaux de stock et des alertes')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('quantiteAlerte')
                                    ->label('Seuil d\'alerte')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('5000')
                                    ->helperText('Quantité minimum avant alerte'),

                                Forms\Components\TextInput::make('quantiteNiveauActuel')
                                    ->label('Niveau actuel')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('25000')
                                    ->helperText('Quantité actuellement en stock'),

                                Forms\Components\TextInput::make('quantiteDerniereMesure')
                                    ->label('Dernière mesure')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('24500')
                                    ->helperText('Dernière mesure effectuée'),
                            ]),
                    ]),

                Section::make('🔧 Statut')
                    ->description('État opérationnel de la cuve')
                    ->schema([
                        Forms\Components\Select::make('actif')
                            ->label('Statut opérationnel')
                            ->options([
                                'actif' => '✅ En service',
                                'maintenance' => '🔧 En maintenance',
                                'hors_service' => '❌ Hors service',
                                'vide' => '📭 Vide',
                            ])
                            ->default('actif')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),

                TextColumn::make('numero')
                    ->label('N° Série')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('produit.nom')
                    ->label('Produit')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('capacite')
                    ->label('Capacité')
                    ->formatStateUsing(fn ($state) => number_format($state, 0, ',', ' ') . ' L')
                    ->alignEnd(),

                TextColumn::make('quantiteNiveauActuel')
                    ->label('Niveau Actuel')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', ' ') . ' L' : '-')
                    ->alignEnd()
                    ->color(function ($state, $record) {
                        if (!$state || !$record->quantiteAlerte) return 'gray';
                        return $state <= $record->quantiteAlerte ? 'danger' : 'success';
                    }),

                TextColumn::make('pourcentage_remplissage')
                    ->label('% Remplissage')
                    ->getStateUsing(function ($record) {
                        if (!$record->quantiteNiveauActuel || !$record->capacite) return 0;
                        return round(($record->quantiteNiveauActuel / $record->capacite) * 100, 1);
                    })
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->badge()
                    ->color(function ($state) {
                        return match (true) {
                            $state <= 20 => 'danger',
                            $state <= 50 => 'warning',
                            default => 'success',
                        };
                    }),

                BadgeColumn::make('actif')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'actif' => 'En service',
                        'maintenance' => 'Maintenance',
                        'hors_service' => 'Hors service',
                        'vide' => 'Vide',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'actif',
                        'warning' => 'maintenance',
                        'danger' => 'hors_service',
                        'gray' => 'vide',
                    ]),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('produit_id')
                    ->label('Produit')
                    ->relationship('produit', 'nom'),

                Tables\Filters\SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        'actif' => 'En service',
                        'maintenance' => 'En maintenance',
                        'hors_service' => 'Hors service',
                        'vide' => 'Vide',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCuves::route('/'),
            'create' => Pages\CreateCuve::route('/create'),
            'edit' => Pages\EditCuve::route('/{record}/edit'),
        ];
    }
}

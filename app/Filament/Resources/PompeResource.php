<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PompeResource\Pages;
use App\Models\Pompe;
use App\Models\Cuve;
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

class PompeResource extends Resource
{
    protected static ?string $model = Pompe::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationLabel = 'Pompes à Essence';

    protected static ?string $modelLabel = 'Pompe';

    protected static ?string $pluralModelLabel = 'Pompes à Essence';

    protected static ?string $navigationGroup = 'Gestion des Stocks & Distribution';

    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant', 'chef_equipe']);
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

                Section::make('🏷️ Identification de la pompe')
                    ->description('Informations d\'identification et de localisation')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom de la pompe')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Pompe N°1'),

                                Forms\Components\TextInput::make('numero')
                                    ->label('Numéro de série')
                                    ->maxLength(255)
                                    ->placeholder('P-001'),
                            ]),

                        Forms\Components\TextInput::make('position')
                            ->label('Position géographique')
                            ->maxLength(255)
                            ->placeholder('Côté Est - Face rue principale')
                            ->helperText('Description de la localisation physique'),
                    ]),

                Section::make('🔗 Connexion aux cuves')
                    ->description('Sélectionner les cuves connectées à cette pompe')
                    ->schema([
                        Forms\Components\CheckboxList::make('cuves')
                            ->label('Cuves connectées')
                            ->relationship('cuves', 'nom')
                            ->options(function () {
                                return Cuve::where('actif', 'actif')
                                    ->with('produit')
                                    ->get()
                                    ->mapWithKeys(function ($cuve) {
                                        $produitNom = $cuve->produit ? $cuve->produit->nom : 'Produit non défini';
                                        return [$cuve->id => "{$cuve->nom} ({$produitNom})"];
                                    });
                            })
                            ->searchable()
                            ->helperText('Sélectionnez toutes les cuves auxquelles cette pompe peut être connectée'),
                    ]),

                Section::make('📊 Informations techniques')
                    ->description('Compteurs et caractéristiques techniques')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('indexDebut')
                                    ->label('Index de début')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('0')
                                    ->helperText('Index initial du compteur'),

                                Forms\Components\TextInput::make('indexActuel')
                                    ->label('Index actuel')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('1250.500')
                                    ->helperText('Index actuel du compteur'),

                                Forms\Components\TextInput::make('debitMaximal')
                                    ->label('Débit maximal')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L/min')
                                    ->placeholder('60')
                                    ->helperText('Débit maximum en litres par minute'),
                            ]),
                    ]),

                Section::make('🔧 Statut et maintenance')
                    ->description('État opérationnel et dernière maintenance')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('statut')
                                    ->label('Statut opérationnel')
                                    ->options([
                                        'active' => '✅ Active',
                                        'maintenance' => '🔧 En maintenance',
                                        'panne' => '❌ En panne',
                                        'hors_service' => '🚫 Hors service',
                                    ])
                                    ->default('active')
                                    ->required(),

                                Forms\Components\DatePicker::make('derniere_maintenance')
                                    ->label('Dernière maintenance')
                                    ->placeholder('Date de la dernière maintenance')
                                    ->helperText('Date de la dernière intervention de maintenance'),
                            ]),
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

                TextColumn::make('position')
                    ->label('Position')
                    ->searchable()
                    ->limit(30),

                TextColumn::make('cuves_connectees')
                    ->label('Cuves connectées')
                    ->getStateUsing(function ($record) {
                        return $record->cuves()
                            ->with('produit')
                            ->get()
                            ->map(function ($cuve) {
                                $produit = $cuve->produit ? $cuve->produit->nom : 'N/A';
                                return "{$cuve->nom} ({$produit})";
                            })
                            ->join(', ');
                    })
                    ->limit(50)
                    ->tooltip(function ($record) {
                        return $record->cuves()
                            ->with('produit')
                            ->get()
                            ->map(function ($cuve) {
                                $produit = $cuve->produit ? $cuve->produit->nom : 'N/A';
                                return "{$cuve->nom} ({$produit})";
                            })
                            ->join(', ');
                    }),

                TextColumn::make('indexActuel')
                    ->label('Index Actuel')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 3, ',', ' ') . ' L' : '-')
                    ->alignEnd(),

                TextColumn::make('debitMaximal')
                    ->label('Débit Max.')
                    ->formatStateUsing(fn ($state) => $state ? $state . ' L/min' : '-')
                    ->alignEnd(),

                BadgeColumn::make('statut')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Active',
                        'maintenance' => 'Maintenance',
                        'panne' => 'En panne',
                        'hors_service' => 'Hors service',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'active',
                        'warning' => 'maintenance',
                        'danger' => 'panne',
                        'gray' => 'hors_service',
                    ]),

                TextColumn::make('derniere_maintenance')
                    ->label('Dernière maintenance')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'active' => 'Active',
                        'maintenance' => 'En maintenance',
                        'panne' => 'En panne',
                        'hors_service' => 'Hors service',
                    ]),

                Tables\Filters\Filter::make('cuves')
                    ->form([
                        Forms\Components\Select::make('cuve_id')
                            ->label('Filtre par cuve')
                            ->relationship('cuves', 'nom')
                            ->searchable()
                            ->preload(),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['cuve_id'],
                            fn ($query) => $query->whereHas('cuves', fn ($q) => $q->where('cuves.id', $data['cuve_id']))
                        );
                    }),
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
            'index' => Pages\ListPompes::route('/'),
            'create' => Pages\CreatePompe::route('/create'),
            'edit' => Pages\EditPompe::route('/{record}/edit'),
        ];
    }
}

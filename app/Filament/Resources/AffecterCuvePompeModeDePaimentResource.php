<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AffecterCuvePompeModeDePaimentResource\Pages;
use App\Models\AffecterCuvePompeModeDePaiment;
use App\Models\Cuve;
use App\Models\Pompe;
use App\Models\Equipe;
use App\Models\ModeDePaiement;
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

class AffecterCuvePompeModeDePaimentResource extends Resource
{
    protected static ?string $model = AffecterCuvePompeModeDePaiment::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Configuration Opérationnelle';

    protected static ?string $modelLabel = 'Configuration';

    protected static ?string $pluralModelLabel = 'Configurations Opérationnelles';

    protected static ?string $navigationGroup = 'Gestion des Stocks & Distribution';

    protected static ?int $navigationSort = 3;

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

                Section::make('🔗 Connexions opérationnelles')
                    ->description('Configuration des liens entre cuves, pompes et équipes')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('cuve_id')
                                    ->label('Cuve de stockage')
                                    ->relationship('cuve', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Sélectionnez la cuve source'),

                                Forms\Components\Select::make('pompe_id')
                                    ->label('Pompe de distribution')
                                    ->relationship('pompe', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Sélectionnez la pompe connectée'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('equipe_id')
                                    ->label('Équipe responsable')
                                    ->relationship('equipe', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Équipe chargée de cette configuration'),

                                Forms\Components\Select::make('mode_de_paiement_id')
                                    ->label('Mode de paiement accepté')
                                    ->relationship('modeDePaiment', 'modeDePaiement_nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Type de paiement (Espèces, Carte, etc.)'),
                            ]),

                        Forms\Components\TextInput::make('affecter_id')
                            ->label('ID d\'affectation')
                            ->maxLength(255)
                            ->placeholder('AFF-001')
                            ->helperText('Identifiant unique pour cette affectation'),
                    ]),

                Section::make('📅 Période d\'activation')
                    ->description('Dates de mise en service et de branchement')
                    ->schema([
                        Forms\Components\DatePicker::make('dateBranchement')
                            ->label('Date de branchement')
                            ->required()
                            ->default(now())
                            ->helperText('Date de mise en service de cette configuration'),
                    ]),

                Section::make('💰 Tarification et subventions')
                    ->description('Prix de vente et informations sur les subventions')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('prixVenteCourant')
                                    ->label('Prix de vente actuel')
                                    ->numeric()
                                    ->step(0.01)
                                    ->suffix('FCFA/L')
                                    ->placeholder('750.00')
                                    ->required(),

                                Forms\Components\TextInput::make('prix_subvention_etat')
                                    ->label('Subvention de l\'État')
                                    ->numeric()
                                    ->step(0.01)
                                    ->suffix('FCFA/L')
                                    ->placeholder('50.00')
                                    ->helperText('Montant de la subvention par litre'),
                            ]),

                        Forms\Components\DatePicker::make('dateFinSubventionEtat')
                            ->label('Fin de subvention')
                            ->placeholder('Date de fin de la subvention')
                            ->helperText('Date d\'expiration de la subvention de l\'État'),
                    ]),

                Section::make('📊 Compteurs et ventes')
                    ->description('Suivi des volumes et des index')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('quantiteTotaleVendue')
                                    ->label('Quantité totale vendue')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('0')
                                    ->helperText('Volume total vendu depuis la mise en service'),

                                Forms\Components\TextInput::make('index_debut')
                                    ->label('Index de début')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('0')
                                    ->helperText('Index initial de la pompe'),

                                Forms\Components\TextInput::make('index_fin')
                                    ->label('Index de fin')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L')
                                    ->placeholder('0')
                                    ->helperText('Index final (si applicable)'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cuve.nom')
                    ->label('Cuve')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->badge()
                    ->color('info'),

                TextColumn::make('pompe.nom')
                    ->label('Pompe')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success'),

                TextColumn::make('equipe.nom')
                    ->label('Équipe')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('warning'),

                TextColumn::make('modeDePaiment.modeDePaiement_nom')
                    ->label('Mode de paiement')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('prixVenteCourant')
                    ->label('Prix de vente')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', ' ') . ' FCFA/L' : '-')
                    ->alignEnd()
                    ->sortable(),

                TextColumn::make('prix_subvention_etat')
                    ->label('Subvention')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', ' ') . ' FCFA/L' : 'Aucune')
                    ->alignEnd()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),

                TextColumn::make('quantiteTotaleVendue')
                    ->label('Volume vendu')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', ' ') . ' L' : '0 L')
                    ->alignEnd()
                    ->sortable(),

                TextColumn::make('dateBranchement')
                    ->label('Date de branchement')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('dateFinSubventionEtat')
                    ->label('Fin subvention')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(function ($state) {
                        if (!$state) return 'gray';
                        return now()->greaterThan($state) ? 'danger' : 'success';
                    })
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('cuve_id')
                    ->label('Cuve')
                    ->relationship('cuve', 'nom')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('pompe_id')
                    ->label('Pompe')
                    ->relationship('pompe', 'nom')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('equipe_id')
                    ->label('Équipe')
                    ->relationship('equipe', 'nom')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('mode_de_paiement_id')
                    ->label('Mode de paiement')
                    ->relationship('modeDePaiment', 'modeDePaiement_nom')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('subvention_active')
                    ->label('Subvention active')
                    ->query(fn ($query) => $query->where('dateFinSubventionEtat', '>', now()))
                    ->toggle(),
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
            'index' => Pages\ListAffecterCuvePompeModeDePaiments::route('/'),
            'create' => Pages\CreateAffecterCuvePompeModeDePaiment::route('/create'),
            'edit' => Pages\EditAffecterCuvePompeModeDePaiment::route('/{record}/edit'),
        ];
    }
}

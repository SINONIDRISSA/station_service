<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FournisseurResource\Pages;
use App\Models\Fournisseur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Support\Enums\FontWeight;

class FournisseurResource extends Resource
{
    protected static ?string $model = Fournisseur::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Fournisseurs';

    protected static ?string $modelLabel = 'Fournisseur';

    protected static ?string $pluralModelLabel = 'Fournisseurs';

    protected static ?string $navigationGroup = 'Gestion des Approvisionnements';

    protected static ?int $navigationSort = 1;

    /**
     * Contrôle d'accès - Seuls les admins et gestionnaires peuvent gérer les fournisseurs
     */
    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire']);
    }

    public static function canCreate(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire']);
    }

    public static function canEdit($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire']);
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

                Section::make('🏢 Type de fournisseur')
                    ->description('Définissez le type de fournisseur')
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label('Type de fournisseur')
                            ->options([
                                'physique' => '👤 Personne physique',
                                'morale' => '🏢 Personne morale (Entreprise)',
                            ])
                            ->required()
                            ->live()
                            ->helperText('Choisissez si c\'est une personne ou une entreprise'),
                    ]),

                Section::make('📋 Informations d\'identification')
                    ->description('Renseignez les informations d\'identité du fournisseur')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom')
                                    ->required(fn (Forms\Get $get) => $get('type') === 'physique')
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'physique')
                                    ->maxLength(255)
                                    ->placeholder('Nom de famille'),

                                Forms\Components\TextInput::make('prenom')
                                    ->label('Prénom')
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'physique')
                                    ->maxLength(255)
                                    ->placeholder('Prénom'),

                                Forms\Components\TextInput::make('raisonsociale')
                                    ->label('Raison sociale')
                                    ->required(fn (Forms\Get $get) => $get('type') === 'morale')
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'morale')
                                    ->maxLength(255)
                                    ->placeholder('Nom de l\'entreprise')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('📞 Informations de contact')
                    ->description('Coordonnées pour joindre le fournisseur')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('telephone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('+223 XX XX XX XX'),

                                Forms\Components\Textarea::make('adresse')
                                    ->label('Adresse complète')
                                    ->required()
                                    ->maxLength(500)
                                    ->rows(3)
                                    ->placeholder('Adresse complète du fournisseur'),
                            ]),
                    ]),

                Section::make('🖼️ Image et statut')
                    ->description('Photo/logo et statut d\'activité')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Photo/Logo')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '1:1',
                                        '4:3',
                                    ])
                                    ->directory('fournisseurs')
                                    ->visibility('public')
                                    ->helperText('Format recommandé: JPG, PNG (max 2MB)'),

                                Forms\Components\Select::make('actif')
                                    ->label('Statut d\'activité')
                                    ->options([
                                        'actif' => '✅ Actif',
                                        'inactif' => '❌ Inactif',
                                        'suspendu' => '⏸️ Suspendu',
                                    ])
                                    ->default('actif')
                                    ->required()
                                    ->helperText('Statut du fournisseur dans le système'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-supplier.png'))
                    ->size(50),

                TextColumn::make('identification')
                    ->label('Identification')
                    ->getStateUsing(function ($record) {
                        if ($record->type === 'physique') {
                            return trim(($record->nom ?? '') . ' ' . ($record->prenom ?? ''));
                        }
                        return $record->raisonsociale ?? 'N/A';
                    })
                    ->searchable(['nom', 'prenom', 'raisonsociale'])
                    ->sortable()
                    ->weight(FontWeight::Medium),

                BadgeColumn::make('type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'physique' => 'Personne',
                        'morale' => 'Entreprise',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'physique',
                        'success' => 'morale',
                    ]),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->icon('heroicon-m-phone')
                    ->copyable()
                    ->copyMessage('Téléphone copié!')
                    ->searchable(),

                TextColumn::make('adresse')
                    ->label('Adresse')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    }),

                BadgeColumn::make('actif')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                        'suspendu' => 'Suspendu',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'actif',
                        'danger' => 'inactif',
                        'warning' => 'suspendu',
                    ]),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'physique' => 'Personne physique',
                        'morale' => 'Personne morale',
                    ]),

                Tables\Filters\SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                        'suspendu' => 'Suspendu',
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
            'index' => Pages\ListFournisseurs::route('/'),
            'create' => Pages\CreateFournisseur::route('/create'),
            'edit' => Pages\EditFournisseur::route('/{record}/edit'),
        ];
    }
}

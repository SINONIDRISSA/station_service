<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProduitResource\Pages;
use App\Filament\Resources\ProduitResource\RelationManagers;
use App\Models\Produit;
use App\Models\Categorie;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Support\Enums\FontWeight;

class ProduitResource extends Resource
{
    protected static ?string $model = Produit::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Produits';

    protected static ?string $modelLabel = 'Produit';

    protected static ?string $pluralModelLabel = 'Produits';

    protected static ?string $navigationGroup = 'Gestion des Produits';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('📋 Informations générales')
                    ->description('Renseignez les informations de base du produit')
                    ->schema([
                        Forms\Components\Hidden::make('user_id')
                            ->default(Auth::id()),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom du produit')
                                    ->placeholder('Ex: Essence Super, Huile Moteur 10W40...')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Nom commercial du produit')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('code')
                                    ->label('Code produit')
                                    ->placeholder('Ex: ESS95, HUILE10W40...')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->helperText('Code unique d\'identification')
                                    ->columnSpan(1),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('categorie_id')
                                    ->label('Catégorie')
                                    ->placeholder('Choisissez une catégorie')
                                    ->relationship('categorie', 'nom', fn ($query) => $query->select('id', 'nom'))
                                    ->searchable()
                                    ->preload(false)
                                    ->getOptionLabelUsing(fn ($value): ?string =>
                                        $value ? Categorie::select('nom')->find($value)?->nom : null
                                    )
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('nom')
                                            ->label('Nom de la catégorie')
                                            ->placeholder('Ex: Carburant, Lubrifiant...')
                                            ->required(),
                                        Forms\Components\Toggle::make('actif')
                                            ->label('Active')
                                            ->default(true),
                                    ])
                                    ->required()
                                    ->columnSpan(1)
                                    ->live(onBlur: true)
                                    ->helperText('Type de produit')
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state) {
                                            $categorie = Categorie::select('id', 'nom')->find($state);
                                            if ($categorie && method_exists($categorie, 'isCarburant') && $categorie->isCarburant()) {
                                                $set('type', Produit::TYPE_CARBURANT);
                                            }
                                        }
                                    }),

                                Forms\Components\Select::make('type')
                                    ->label('Type de produit')
                                    ->placeholder('Sélectionnez le type')
                                    ->options(Produit::getTypes())
                                    ->required()
                                    ->helperText('Détermine l\'unité de vente')
                                    ->columnSpan(1),
                            ]),

                        Forms\Components\FileUpload::make('image')
                            ->label('🖼️ Image du produit')
                            ->image()
                            ->directory('produits')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->helperText('Image d\'illustration du produit (optionnel)')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('💰 Informations tarifaires')
                    ->description('Configurez les prix d\'achat, marge et prix de vente en FCFA')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('prixAchat')
                                    ->label('Prix d\'achat')
                                    ->placeholder('Ex: 750')
                                    ->prefix('FCFA')
                                    ->numeric()
                                    ->step(0.01)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->helperText('Coût d\'achat unitaire')
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $marge = $get('margePourcentage');
                                        if ($state && $marge && is_numeric($state) && is_numeric($marge)) {
                                            $prixVente = $state * (1 + ($marge / 100));
                                            $set('prixVente', round($prixVente, 2));
                                        }
                                    }),

                                Forms\Components\TextInput::make('margePourcentage')
                                    ->label('Marge bénéficiaire')
                                    ->placeholder('Ex: 15.5')
                                    ->suffix('%')
                                    ->numeric()
                                    ->step(0.1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->helperText('Pourcentage de marge appliqué')
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $prixAchat = $get('prixAchat');
                                        if ($state && $prixAchat && is_numeric($state) && is_numeric($prixAchat)) {
                                            $prixVente = $prixAchat * (1 + ($state / 100));
                                            $set('prixVente', round($prixVente, 2));
                                        }
                                    }),

                                Forms\Components\TextInput::make('prixVente')
                                    ->label('Prix de vente')
                                    ->placeholder('Calculé automatiquement')
                                    ->prefix('FCFA')
                                    ->numeric()
                                    ->step(0.01)
                                    ->required()
                                    ->helperText('Prix final au client'),
                            ]),

                        Forms\Components\Placeholder::make('unite_info')
                            ->label('📦 Unité de vente')
                            ->content(function (callable $get) {
                                static $cache = [];
                                $type = $get('type');
                                $categorieId = $get('categorie_id');

                                $key = ($type ?? 'null') . '_' . ($categorieId ?? 'null');
                                if (isset($cache[$key])) {
                                    return $cache[$key];
                                }

                                if ($type === Produit::TYPE_CARBURANT) {
                                    return $cache[$key] = '⛽ Prix par litre (carburant) - Vente en volume';
                                }

                                if ($categorieId) {
                                    $categorie = Categorie::select('id', 'nom')->find($categorieId);
                                    if ($categorie && method_exists($categorie, 'isCarburant') && $categorie->isCarburant()) {
                                        return $cache[$key] = '⛽ Prix par litre (carburant) - Vente en volume';
                                    }
                                }

                                return $cache[$key] = '📦 Prix à l\'unité - Vente par pièce';
                            })
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('calcul_info')
                            ->label('🧮 Calcul automatique')
                            ->content(function (callable $get) {
                                $prixAchat = $get('prixAchat');
                                $marge = $get('margePourcentage');
                                $prixVente = $get('prixVente');

                                if ($prixAchat && $marge && $prixVente &&
                                    is_numeric($prixAchat) && is_numeric($marge) && is_numeric($prixVente)) {
                                    $benefice = round($prixVente - $prixAchat, 2);
                                    return "Prix d'achat: {$prixAchat} FCFA + Marge {$marge}% = Bénéfice: {$benefice} FCFA";
                                }

                                return 'Remplissez le prix d\'achat et la marge pour voir le calcul';
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('📦 Gestion des stocks')
                    ->description('Configurez les seuils de stock et la quantité actuelle')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('stockActuel')
                                    ->label('Stock actuel')
                                    ->placeholder('Ex: 15000')
                                    ->numeric()
                                    ->step(0.01)
                                    ->default(0)
                                    ->helperText('Quantité en stock maintenant'),

                                Forms\Components\TextInput::make('stockMinimum')
                                    ->label('Stock minimum')
                                    ->placeholder('Ex: 5000')
                                    ->numeric()
                                    ->step(0.01)
                                    ->required()
                                    ->helperText('Seuil d\'alerte pour réappro'),

                                Forms\Components\TextInput::make('stockMaximum')
                                    ->label('Stock maximum')
                                    ->placeholder('Ex: 20000')
                                    ->numeric()
                                    ->step(0.01)
                                    ->required()
                                    ->helperText('Capacité maximale de stockage'),
                            ]),

                        Forms\Components\Toggle::make('actif')
                            ->label('✅ Produit actif')
                            ->default(true)
                            ->helperText('Désactiver pour arrêter la vente de ce produit')
                            ->inline(false)
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('stock_info')
                            ->label('📊 Informations de stock')
                            ->content(function (callable $get) {
                                $stockActuel = $get('stockActuel') ?? 0;
                                $stockMin = $get('stockMinimum') ?? 0;
                                $stockMax = $get('stockMaximum') ?? 0;
                                $type = $get('type');

                                $unite = ($type === Produit::TYPE_CARBURANT) ? 'litres' : 'unités';

                                if ($stockMax > 0 && is_numeric($stockActuel) && is_numeric($stockMin)) {
                                    $pourcentage = round(($stockActuel / $stockMax) * 100, 1);
                                    $status = $stockActuel <= $stockMin ? '🔴 Stock faible' : '🟢 Stock normal';

                                    return "{$status} - {$stockActuel} {$unite} ({$pourcentage}% de la capacité max)";
                                }

                                return "Remplissez les valeurs pour voir le statut du stock";
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['categorie:id,nom', 'user:id,name']))
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image')
                    ->circular()
                    ->size(40),

                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->limit(30),

                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('categorie.nom')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn (?string $state): string => match (true) {
                        !$state => 'gray',
                        str_contains(strtolower($state), 'carburant') => 'warning',
                        str_contains(strtolower($state), 'lubrifiant') => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        Produit::TYPE_CARBURANT => 'warning',
                        Produit::TYPE_LUBRIFIANT => 'info',
                        Produit::TYPE_ACCESSOIRE => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string =>
                        $state ? (Produit::getTypes()[$state] ?? $state) : ''
                    ),

                Tables\Columns\TextColumn::make('prixAchat')
                    ->label('Prix Achat')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('prixVente')
                    ->label('Prix Vente')
                    ->money('XOF')
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('success'),

                Tables\Columns\TextColumn::make('margePourcentage')
                    ->label('Marge')
                    ->suffix('%')
                    ->numeric(decimalPlaces: 1)
                    ->color('info')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('unite')
                    ->label('Unité')
                    ->badge()
                    ->color(fn (Produit $record): string =>
                        method_exists($record, 'isCarburant') && $record->isCarburant() ? 'warning' : 'gray'
                    )
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stockActuel')
                    ->label('Stock Actuel')
                    ->numeric(decimalPlaces: 2)
                    ->badge()
                    ->color(fn (Produit $record): string => match (true) {
                        $record->stockActuel <= 0 => 'danger',
                        method_exists($record, 'hasStockFaible') && $record->hasStockFaible() => 'warning',
                        default => 'success',
                    })
                    ->icon(fn (Produit $record): string => match (true) {
                        $record->stockActuel <= 0 => 'heroicon-o-x-mark',
                        method_exists($record, 'hasStockFaible') && $record->hasStockFaible() => 'heroicon-o-exclamation-triangle',
                        default => 'heroicon-o-check',
                    }),

                Tables\Columns\TextColumn::make('stockMinimum')
                    ->label('Stock Min')
                    ->numeric(decimalPlaces: 2)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('stockMaximum')
                    ->label('Stock Max')
                    ->numeric(decimalPlaces: 2)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('actif')
                    ->label('Actif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Créé par')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('categorie_id')
                    ->label('Catégorie')
                    ->relationship('categorie', 'nom', fn ($query) => $query->select('id', 'nom'))
                    ->searchable()
                    ->preload(false),

                SelectFilter::make('type')
                    ->label('Type')
                    ->options(Produit::getTypes()),

                SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        '1' => 'Actif',
                        '0' => 'Inactif',
                    ]),

                Tables\Filters\Filter::make('carburants')
                    ->label('Carburants seulement')
                    ->query(fn (Builder $query): Builder =>
                        method_exists(Produit::class, 'scopeCarburants')
                            ? $query->carburants()
                            : $query->where('type', Produit::TYPE_CARBURANT)
                    ),

                Tables\Filters\Filter::make('stock_faible')
                    ->label('Stock faible')
                    ->query(fn (Builder $query): Builder =>
                        method_exists(Produit::class, 'scopeStockFaible')
                            ? $query->stockFaible()
                            : $query->whereRaw('stockActuel <= stockMinimum')
                    ),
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
            ->defaultSort('created_at', 'desc')
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(25)
            ->poll(null); // Désactiver le polling automatique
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
            'index' => Pages\ListProduits::route('/'),
            'create' => Pages\CreateProduit::route('/create'),
            'edit' => Pages\EditProduit::route('/{record}/edit'),
        ];
    }
}

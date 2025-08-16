<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FournisseurLivraisonProduitReglementResource\Pages;
use App\Models\FournisseurLivraisonProduitReglement;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Livraison;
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
use Filament\Forms\Get;

class FournisseurLivraisonProduitReglementResource extends Resource
{
    protected static ?string $model = FournisseurLivraisonProduitReglement::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Commandes & Livraisons';

    protected static ?string $modelLabel = 'Commande';

    protected static ?string $pluralModelLabel = 'Commandes & Livraisons';

    protected static ?string $navigationGroup = 'Gestion des Approvisionnements';

    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'operateur']);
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

                Section::make('🏢 Informations de base')
                    ->description('Sélectionnez le fournisseur et le produit')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('fournisseur_id')
                                    ->label('Fournisseur')
                                    ->options(function () {
                                        return Fournisseur::all()->mapWithKeys(function ($fournisseur) {
                                            $label = $fournisseur->type === 'physique'
                                                ? "{$fournisseur->nom} {$fournisseur->prenom}"
                                                : $fournisseur->raisonsociale;
                                            return [$fournisseur->id => $label];
                                        });
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\Select::make('type')
                                            ->options([
                                                'physique' => 'Personne physique',
                                                'morale' => 'Personne morale',
                                            ])
                                            ->required(),
                                        Forms\Components\TextInput::make('nom')->required(),
                                        Forms\Components\TextInput::make('telephone')->required(),
                                        Forms\Components\TextInput::make('adresse')->required(),
                                    ]),

                                Forms\Components\Select::make('produit_id')
                                    ->label('Produit')
                                    ->relationship('produit', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('nom')->required(),
                                        Forms\Components\TextInput::make('code')->required(),
                                        Forms\Components\Select::make('categorie_id')
                                            ->relationship('categorie', 'nom')
                                            ->required(),
                                    ]),
                            ]),
                    ]),

                Section::make('📋 Commande')
                    ->description('Détails de la commande')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('numeroCommande')
                                    ->label('N° Commande')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->placeholder('CMD-2024-001'),

                                Forms\Components\TextInput::make('bonDeCommande')
                                    ->label('Bon de commande')
                                    ->placeholder('BC-2024-001'),

                                Forms\Components\DatePicker::make('dateCommande')
                                    ->label('Date de commande')
                                    ->required()
                                    ->default(now()),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('quantiteCommande')
                                    ->label('Quantité commandée')
                                    ->required()
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L/Kg')
                                    ->placeholder('1000.000'),

                                Forms\Components\Select::make('etatCommande')
                                    ->label('État de la commande')
                                    ->options([
                                        'en_attente' => '⏳ En attente',
                                        'confirmee' => '✅ Confirmée',
                                        'en_cours' => '🔄 En cours',
                                        'livree' => '📦 Livrée',
                                        'annulee' => '❌ Annulée',
                                    ])
                                    ->default('en_attente')
                                    ->required(),
                            ]),
                    ]),

                Section::make('🚚 Livraison')
                    ->description('Informations sur la livraison (optionnel)')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('livraison_id')
                                    ->label('ID Livraison')
                                    ->placeholder('Référence de livraison'),

                                Forms\Components\DatePicker::make('dateLivraison')
                                    ->label('Date de livraison'),

                                Forms\Components\Select::make('etatLivraison')
                                    ->label('État de la livraison')
                                    ->options([
                                        'prevue' => '📅 Prévue',
                                        'en_transit' => '🚛 En transit',
                                        'livree' => '✅ Livrée',
                                        'retardee' => '⏰ Retardée',
                                        'annulee' => '❌ Annulée',
                                    ]),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('quantiteLivraison')
                                    ->label('Quantité livrée')
                                    ->numeric()
                                    ->step(0.001)
                                    ->suffix('L/Kg')
                                    ->placeholder('1000.000'),

                                Forms\Components\TextInput::make('PrixLivraison')
                                    ->label('Prix de livraison')
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('CFA')
                                    ->placeholder('500000.00'),
                            ]),
                    ]),

                Section::make('💳 Règlement & Statut')
                    ->description('Informations de règlement et résolution')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('reglement_id')
                                    ->label('ID Règlement')
                                    ->placeholder('Référence du règlement'),

                                Forms\Components\Select::make('etatResolu')
                                    ->label('État de résolution')
                                    ->options([
                                        'en_cours' => '🔄 En cours',
                                        'resolu' => '✅ Résolu',
                                        'probleme' => '⚠️ Problème',
                                        'litige' => '⚖️ Litige',
                                    ]),

                                Forms\Components\Select::make('actif')
                                    ->label('Statut')
                                    ->options([
                                        'actif' => '✅ Actif',
                                        'inactif' => '❌ Inactif',
                                        'archive' => '📁 Archivé',
                                    ])
                                    ->default('actif'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['fournisseur', 'produit']))
            ->columns([
                TextColumn::make('numeroCommande')
                    ->label('N° Commande')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->copyable(),

                TextColumn::make('fournisseur.nom')
                    ->label('Fournisseur')
                    ->getStateUsing(function ($record) {
                        if ($record->fournisseur) {
                            if ($record->fournisseur->type === 'physique') {
                                return trim(($record->fournisseur->nom ?? '') . ' ' . ($record->fournisseur->prenom ?? ''));
                            }
                            return $record->fournisseur->raisonsociale ?? 'N/A';
                        }
                        return 'N/A';
                    })
                    ->searchable(['fournisseur.nom', 'fournisseur.prenom', 'fournisseur.raisonsociale'])
                    ->sortable(),

                TextColumn::make('produit.nom')
                    ->label('Produit')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantiteCommande')
                    ->label('Qté Commandée')
                    ->formatStateUsing(fn ($state) => number_format($state, 3) . ' L/Kg')
                    ->alignEnd(),

                TextColumn::make('quantiteLivraison')
                    ->label('Qté Livrée')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 3) . ' L/Kg' : '-')
                    ->alignEnd(),

                BadgeColumn::make('etatCommande')
                    ->label('État Commande')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'en_cours' => 'En cours',
                        'livree' => 'Livrée',
                        'annulee' => 'Annulée',
                        default => $state,
                    })
                    ->colors([
                        'warning' => 'en_attente',
                        'success' => 'confirmee',
                        'primary' => 'en_cours',
                        'success' => 'livree',
                        'danger' => 'annulee',
                    ]),

                BadgeColumn::make('etatLivraison')
                    ->label('État Livraison')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'prevue' => 'Prévue',
                        'en_transit' => 'En transit',
                        'livree' => 'Livrée',
                        'retardee' => 'Retardée',
                        'annulee' => 'Annulée',
                        default => '-',
                    })
                    ->colors([
                        'gray' => 'prevue',
                        'primary' => 'en_transit',
                        'success' => 'livree',
                        'warning' => 'retardee',
                        'danger' => 'annulee',
                    ]),

                TextColumn::make('PrixLivraison')
                    ->label('Prix')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', ' ') . ' CFA' : '-')
                    ->alignEnd(),

                TextColumn::make('dateCommande')
                    ->label('Date Commande')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('etatCommande')
                    ->label('État Commande')
                    ->options([
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'en_cours' => 'En cours',
                        'livree' => 'Livrée',
                        'annulee' => 'Annulée',
                    ]),

                Tables\Filters\SelectFilter::make('etatLivraison')
                    ->label('État Livraison')
                    ->options([
                        'prevue' => 'Prévue',
                        'en_transit' => 'En transit',
                        'livree' => 'Livrée',
                        'retardee' => 'Retardée',
                        'annulee' => 'Annulée',
                    ]),

                Tables\Filters\SelectFilter::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->options(function () {
                        return Fournisseur::all()->mapWithKeys(function ($fournisseur) {
                            $label = $fournisseur->type === 'physique'
                                ? "{$fournisseur->nom} {$fournisseur->prenom}"
                                : $fournisseur->raisonsociale;
                            return [$fournisseur->id => $label];
                        });
                    }),

                Tables\Filters\SelectFilter::make('produit_id')
                    ->label('Produit')
                    ->relationship('produit', 'nom'),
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
            'index' => Pages\ListFournisseurLivraisonProduitReglements::route('/'),
            'create' => Pages\CreateFournisseurLivraisonProduitReglement::route('/create'),
            'edit' => Pages\EditFournisseurLivraisonProduitReglement::route('/{record}/edit'),
        ];
    }
}

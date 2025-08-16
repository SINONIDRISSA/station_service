<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VenteResource\Pages;
use App\Models\Vente;
use App\Models\Pompe;
use App\Models\User;
use App\Models\Equipe;
use App\Models\Produit;
use App\Models\ModeDePaiement;
use App\Models\IndexPompe;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Carbon\Carbon;

class VenteResource extends Resource
{
    protected static ?string $model = Vente::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Ventes';

    protected static ?string $modelLabel = 'Vente';

    protected static ?string $pluralModelLabel = 'Ventes';

    protected static ?string $navigationGroup = 'Gestion des Ventes';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('� Saisie Ventes Post-Service')
                    ->description('Enregistrement des ventes après clôture du service pompiste')
                    ->schema([
                        Select::make('index_pompe_id')
                            ->label('Service/Index Pompe')
                            ->options(function () {
                                return IndexPompe::with(['pompe', 'pompiste'])
                                    ->where('statut', 'termine')
                                    ->whereNull('recette_remise') // Services pas encore traités
                                    ->get()
                                    ->mapWithKeys(function ($index) {
                                        return [
                                            $index->id => "{$index->pompe->nom} - {$index->pompiste->name} ({$index->date_service})"
                                        ];
                                    });
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $indexPompe = IndexPompe::with(['pompe', 'pompiste', 'equipe'])->find($state);
                                    if ($indexPompe) {
                                        $set('pompe_id', $indexPompe->pompe_id);
                                        $set('pompiste_id', $indexPompe->pompiste_id);
                                        $set('equipe_id', $indexPompe->equipe_id);
                                    }
                                }
                            }),

                        Select::make('client_id')
                            ->label('Client (Optionnel)')
                            ->options(Client::all()->pluck('nom_complet', 'id'))
                            ->searchable()
                            ->nullable()
                            ->placeholder('Client de passage'),

                        Hidden::make('pompe_id'),
                        Hidden::make('pompiste_id'),
                        Hidden::make('equipe_id'),
                    ]),

                Section::make('�️ Détails de la Vente')
                    ->schema([
                        Select::make('produit_id')
                            ->label('Produit/Carburant')
                            ->options(Produit::where('type', 'carburant')->pluck('nom', 'id'))
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $produit = Produit::find($state);
                                    if ($produit) {
                                        $set('prix_unitaire', $produit->prixVente);
                                    }
                                }
                            }),

                        TextInput::make('quantite')
                            ->label('Quantité (Litres)')
                            ->numeric()
                            ->required()
                            ->step(0.001)
                            ->suffix('L')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $prix = (float) $get('prix_unitaire');
                                if ($state > 0 && $prix > 0) {
                                    $set('montant_total', $state * $prix);
                                }
                            }),

                        TextInput::make('prix_unitaire')
                            ->label('Prix Unitaire')
                            ->numeric()
                            ->required()
                            ->suffix('CFA/L')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $quantite = (float) $get('quantite');
                                if ($quantite > 0 && $state > 0) {
                                    $set('montant_total', $quantite * $state);
                                }
                            }),

                        TextInput::make('montant_total')
                            ->label('Montant Total')
                            ->numeric()
                            ->required()
                            ->suffix('CFA')
                            ->readonly(),
                    ])
                    ->columns(2),

                Section::make('� Paiement et Mode')
                    ->schema([
                        Repeater::make('paiements')
                            ->label('Modes de Paiement')
                            ->schema([
                                Select::make('mode_paiement_id')
                                    ->label('Mode')
                                    ->options(ModeDePaiement::all()->pluck('nom', 'id'))
                                    ->required(),

                                TextInput::make('montant')
                                    ->label('Montant')
                                    ->numeric()
                                    ->required()
                                    ->suffix('CFA'),

                                TextInput::make('reference')
                                    ->label('Référence')
                                    ->placeholder('N° chèque, transaction, etc.'),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->addActionLabel('+ Ajouter mode paiement'),

                        DateTimePicker::make('date_vente')
                            ->label('Date/Heure Vente')
                            ->default(now())
                            ->required(),

                        Textarea::make('observations')
                            ->label('Observations')
                            ->placeholder('Remarques sur cette vente...')
                            ->rows(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_vente')
                    ->label('N° Vente')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->color('primary'),

                TextColumn::make('client.nom_complet')
                    ->label('Client')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('success')
                    ->placeholder('Client standard')
                    ->getStateUsing(function ($record) {
                        return $record->client?->nom_complet ?? 'Client standard';
                    }),

                TextColumn::make('numero_facture')
                    ->label('N° Facture')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),

                IconColumn::make('facturable')
                    ->label('Facturable')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),

                IconColumn::make('prix_automatique')
                    ->label('Prix Auto')
                    ->boolean()
                    ->trueColor('primary')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-cog-6-tooth')
                    ->falseIcon('heroicon-o-minus-circle'),

                TextColumn::make('date_heure_vente')
                    ->label('Date/Heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('pompiste.name')
                    ->label('Pompiste')
                    ->sortable()
                    ->searchable()
                    ->getStateUsing(function ($record) {
                        return $record->pompiste?->name ?? 'N/A';
                    })
                    ->description(fn($record) => $record->pompiste?->numero_pompiste ?? ''),

                TextColumn::make('pompe.nom')
                    ->label('Pompe')
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->getStateUsing(function ($record) {
                        return $record->pompe?->nom ?? 'N/A';
                    }),

                TextColumn::make('produit.nom')
                    ->label('Produit')
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->getStateUsing(function ($record) {
                        return $record->produit?->nom ?? 'N/A';
                    }),

                TextColumn::make('quantite')
                    ->label('Quantité')
                    ->numeric(decimalPlaces: 3)
                    ->suffix(' L')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('montant_total')
                    ->label('Montant')
                    ->money('CFA')
                    ->sortable()
                    ->color('success')
                    ->weight('bold'),

                TextColumn::make('montant_remis')
                    ->label('Montant Remis')
                    ->money('CFA')
                    ->sortable()
                    ->placeholder('-')
                    ->color(fn($record) =>
                        $record->ecart_montant > 0 ? 'warning' :
                        ($record->ecart_montant < 0 ? 'danger' : 'success')
                    ),

                TextColumn::make('ecart_montant')
                    ->label('Écart')
                    ->money('CFA')
                    ->sortable()
                    ->placeholder('0')
                    ->color(fn($record) =>
                        $record->ecart_montant > 0 ? 'warning' :
                        ($record->ecart_montant < 0 ? 'danger' : 'success')
                    ),

                TextColumn::make('modes_paiement_count')
                    ->label('Multi-paiements')
                    ->getStateUsing(function ($record) {
                        $details = $record->modes_paiement_details;
                        if (is_string($details)) {
                            $details = json_decode($details, true);
                        }
                        return is_array($details) ? count($details) : 0;
                    })
                    ->badge()
                    ->color('info')
                    ->placeholder('0'),

                TextColumn::make('modeDePaiement.modeDePaiement_nom')
                    ->label('Mode Paiement')
                    ->sortable()
                    ->badge()
                    ->getStateUsing(function ($record) {
                        return $record->modeDePaiement?->modeDePaiement_nom ?? 'N/A';
                    }),

                TextColumn::make('mode_paiement_info')
                    ->label('Référence')
                    ->getStateUsing(function ($record) {
                        $modePaiement = $record->modeDePaiement?->modeDePaiement_nom ?? '';
                        return match($modePaiement) {
                            'Bon' => $record->numero_bon ?? 'N/A',
                            'Ticket' => $record->numero_ticket ?? 'N/A',
                            'Carte' => $record->numero_carte ?? 'N/A',
                            'Espèces' => 'Espèces',
                            default => 'N/A',
                        };
                    }),

                BadgeColumn::make('statut')
                    ->label('Statut')
                    ->colors([
                        'warning' => 'en_attente',
                        'success' => 'validee',
                        'danger' => 'annulee',
                    ])
                    ->formatStateUsing(fn($state) => match($state) {
                        'en_attente' => 'En attente',
                        'validee' => 'Validée',
                        'annulee' => 'Annulée',
                        default => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('pompiste_id')
                    ->label('Pompiste')
                    ->relationship('pompiste', 'name'),

                Tables\Filters\SelectFilter::make('pompe_id')
                    ->label('Pompe')
                    ->relationship('pompe', 'nom'),

                Tables\Filters\SelectFilter::make('produit_id')
                    ->label('Produit')
                    ->relationship('produit', 'nom'),

                Tables\Filters\SelectFilter::make('mode_de_paiement_id')
                    ->label('Mode de paiement')
                    ->relationship('modeDePaiement', 'modeDePaiement_nom'),

                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'validee' => 'Validée',
                        'annulee' => 'Annulée',
                    ]),

                Tables\Filters\Filter::make('date_vente')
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
                                fn(Builder $query, $date): Builder => $query->whereDate('date_heure_vente', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date_heure_vente', '<=', $date),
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
            ->defaultSort('date_heure_vente', 'desc');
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
            'index' => Pages\ListVentes::route('/'),
            'create' => Pages\CreateVente::route('/create'),
            'view' => Pages\ViewVente::route('/{record}'),
            'edit' => Pages\EditVente::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('statut', 'en_attente')->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return static::getNavigationBadge() > 0 ? 'warning' : 'success';
    }
}

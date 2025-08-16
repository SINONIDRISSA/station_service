<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepenseResource\Pages;
use App\Models\Depense;
use App\Models\Fournisseur;
use App\Models\ModeDePaiement;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Colors\Color;
use Filament\Facades\Filament;

class DepenseResource extends Resource
{
    protected static ?string $model = Depense::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Dépenses';

    protected static ?string $pluralModelLabel = 'Dépenses';

    protected static ?string $modelLabel = 'Dépense';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Générales')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('numero_depense')
                                    ->label('Numéro de Dépense')
                                    ->disabled()
                                    ->default(fn() => (new Depense)->genererNumeroDepense()),

                                Forms\Components\Select::make('categorie_depense')
                                    ->label('Catégorie')
                                    ->options([
                                        'entretien_station' => 'Entretien Station',
                                        'entretien_pompes' => 'Entretien Pompes',
                                        'entretien_cuves' => 'Entretien Cuves',
                                        'fournitures_bureau' => 'Fournitures Bureau',
                                        'electricite' => 'Électricité',
                                        'eau' => 'Eau',
                                        'telephonie' => 'Téléphonie',
                                        'internet' => 'Internet',
                                        'assurance' => 'Assurance',
                                        'taxes_impots' => 'Taxes & Impôts',
                                        'salaires' => 'Salaires',
                                        'charges_sociales' => 'Charges Sociales',
                                        'transport' => 'Transport',
                                        'carburant_vehicules' => 'Carburant Véhicules',
                                        'equipements' => 'Équipements',
                                        'securite' => 'Sécurité',
                                        'nettoyage' => 'Nettoyage',
                                        'marketing' => 'Marketing',
                                        'formation' => 'Formation',
                                        'conseil_juridique' => 'Conseil Juridique',
                                        'autres' => 'Autres',
                                    ])
                                    ->required()
                                    ->searchable(),

                                Forms\Components\DatePicker::make('date_depense')
                                    ->label('Date de Dépense')
                                    ->default(now())
                                    ->required(),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('libelle')
                                    ->label('Libellé')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('sous_categorie')
                                    ->label('Sous-catégorie')
                                    ->maxLength(255),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('Montants')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('montant_ht')
                                    ->label('Montant HT')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $montantHT = floatval($state);
                                        $tauxTVA = 18; // TVA Sénégal
                                        $montantTVA = $montantHT * ($tauxTVA / 100);
                                        $montantTTC = $montantHT + $montantTVA;

                                        $set('montant_tva', number_format($montantTVA, 2, '.', ''));
                                        $set('montant_ttc', number_format($montantTTC, 2, '.', ''));
                                    }),

                                Forms\Components\TextInput::make('montant_tva')
                                    ->label('Montant TVA (18%)')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('montant_ttc')
                                    ->label('Montant TTC')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(),
                            ]),
                    ]),

                Forms\Components\Section::make('Fournisseur et Facturation')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('fournisseur_id')
                                    ->label('Fournisseur')
                                    ->options(Fournisseur::pluck('nom', 'id'))
                                    ->searchable()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('nom')
                                            ->required(),
                                        Forms\Components\TextInput::make('telephone'),
                                        Forms\Components\TextInput::make('email'),
                                        Forms\Components\Textarea::make('adresse'),
                                    ]),

                                Forms\Components\TextInput::make('numero_facture')
                                    ->label('Numéro de Facture'),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('date_facture')
                                    ->label('Date de Facture'),

                                Forms\Components\DatePicker::make('date_echeance')
                                    ->label('Date d\'Échéance')
                                    ->after('date_facture'),
                            ]),
                    ]),

                Forms\Components\Section::make('Paiement')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('mode_paiement_id')
                                    ->label('Mode de Paiement')
                                    ->options(ModeDePaiement::pluck('nom', 'id'))
                                    ->searchable(),

                                Forms\Components\Select::make('statut_paiement')
                                    ->label('Statut Paiement')
                                    ->options([
                                        'en_attente' => 'En attente',
                                        'partiellement_paye' => 'Partiellement payé',
                                        'paye' => 'Payé',
                                        'annule' => 'Annulé',
                                        'en_retard' => 'En retard',
                                    ])
                                    ->default('en_attente')
                                    ->required(),

                                Forms\Components\DatePicker::make('date_paiement')
                                    ->label('Date de Paiement')
                                    ->visible(fn(callable $get) => in_array($get('statut_paiement'), ['paye', 'partiellement_paye'])),
                            ]),

                        Forms\Components\TextInput::make('reference_paiement')
                            ->label('Référence de Paiement')
                            ->visible(fn(callable $get) => in_array($get('statut_paiement'), ['paye', 'partiellement_paye'])),
                    ]),

                Forms\Components\Section::make('Récurrence')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('recurrente')
                                    ->label('Dépense Récurrente')
                                    ->reactive(),

                                Forms\Components\Select::make('frequence_recurrence')
                                    ->label('Fréquence')
                                    ->options([
                                        'mensuelle' => 'Mensuelle',
                                        'trimestrielle' => 'Trimestrielle',
                                        'semestrielle' => 'Semestrielle',
                                        'annuelle' => 'Annuelle',
                                    ])
                                    ->visible(fn(callable $get) => $get('recurrente')),

                                Forms\Components\DatePicker::make('prochaine_echeance')
                                    ->label('Prochaine Échéance')
                                    ->visible(fn(callable $get) => $get('recurrente')),
                            ]),
                    ]),

                Forms\Components\Section::make('Documents et Justificatifs')
                    ->schema([
                        Forms\Components\FileUpload::make('facture_path')
                            ->label('Facture')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->directory('depenses/factures')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('justificatif_path')
                            ->label('Justificatifs')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->directory('depenses/justificatifs')
                            ->visibility('private')
                            ->multiple(),
                    ]),

                Forms\Components\Section::make('Notes et Approbation')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('approuve_par')
                                    ->label('Approuvé par')
                                    ->options(User::where('type_utilisateur', 'gerant')->pluck('name', 'id'))
                                    ->searchable(),

                                Forms\Components\DateTimePicker::make('date_approbation')
                                    ->label('Date d\'Approbation')
                                    ->visible(fn(callable $get) => !empty($get('approuve_par'))),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_depense')
                    ->label('N° Dépense')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_depense')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('libelle')
                    ->label('Libellé')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('categorie_libelle')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Entretien Station', 'Entretien Pompes', 'Entretien Cuves' => 'warning',
                        'Électricité', 'Eau', 'Téléphonie', 'Internet' => 'info',
                        'Salaires', 'Charges Sociales' => 'success',
                        'Taxes & Impôts', 'Assurance' => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('fournisseur.nom')
                    ->label('Fournisseur')
                    ->searchable(),

                Tables\Columns\TextColumn::make('montant_ttc')
                    ->label('Montant TTC')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->sortable(),

                Tables\Columns\TextColumn::make('statut_label')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(Depense $record): string => $record->statut_color),

                Tables\Columns\TextColumn::make('date_echeance')
                    ->label('Échéance')
                    ->date('d/m/Y')
                    ->color(fn(Depense $record) => $record->estEnRetard() ? 'danger' : null)
                    ->sortable(),

                Tables\Columns\IconColumn::make('recurrente')
                    ->label('Récurrente')
                    ->boolean()
                    ->trueIcon('heroicon-o-arrow-path')
                    ->falseIcon('heroicon-o-minus'),
            ])
            ->filters([
                SelectFilter::make('statut_paiement')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'partiellement_paye' => 'Partiellement payé',
                        'paye' => 'Payé',
                        'annule' => 'Annulé',
                        'en_retard' => 'En retard',
                    ]),

                SelectFilter::make('categorie_depense')
                    ->label('Catégorie')
                    ->options([
                        'entretien_station' => 'Entretien Station',
                        'entretien_pompes' => 'Entretien Pompes',
                        'entretien_cuves' => 'Entretien Cuves',
                        'electricite' => 'Électricité',
                        'eau' => 'Eau',
                        'salaires' => 'Salaires',
                        'assurance' => 'Assurance',
                        'taxes_impots' => 'Taxes & Impôts',
                    ]),

                Filter::make('date_depense')
                    ->form([
                        DatePicker::make('date_debut')->label('Date début'),
                        DatePicker::make('date_fin')->label('Date fin'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_debut'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date_depense', '>=', $date),
                            )
                            ->when(
                                $data['date_fin'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date_depense', '<=', $date),
                            );
                    }),

                Tables\Filters\TernaryFilter::make('recurrente')
                    ->label('Dépenses récurrentes'),

                Tables\Filters\TernaryFilter::make('en_retard')
                    ->label('En retard')
                    ->queries(
                        true: fn(Builder $query) => $query->enRetard(),
                        false: fn(Builder $query) => $query->where(function ($q) {
                            $q->where('statut_paiement', 'paye')
                              ->orWhere('date_echeance', '>=', Carbon::today())
                              ->orWhereNull('date_echeance');
                        }),
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('marquer_paye')
                    ->label('Marquer Payé')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->form([
                        Forms\Components\DatePicker::make('date_paiement')
                            ->label('Date de Paiement')
                            ->default(now())
                            ->required(),
                        Forms\Components\TextInput::make('reference_paiement')
                            ->label('Référence de Paiement'),
                    ])
                    ->action(function (Depense $record, array $data) {
                        $record->update([
                            'statut_paiement' => 'paye',
                            'date_paiement' => $data['date_paiement'],
                            'reference_paiement' => $data['reference_paiement'],
                        ]);
                    })
                    ->visible(fn(Depense $record) => $record->statut_paiement !== 'paye'),

                Tables\Actions\Action::make('approuver')
                    ->label('Approuver')
                    ->icon('heroicon-o-hand-thumb-up')
                    ->color('warning')
                    ->action(function (Depense $record) {
                        $record->update([
                            'approuve_par' => Filament::auth()->id(),
                            'date_approbation' => now(),
                        ]);
                    })
                    ->visible(fn(Depense $record) => empty($record->approuve_par)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('marquer_paye')
                        ->label('Marquer comme Payé')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function (Depense $record) {
                                $record->update([
                                    'statut_paiement' => 'paye',
                                    'date_paiement' => now(),
                                ]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('date_depense', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informations Générales')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('numero_depense')
                                    ->label('Numéro de Dépense'),

                                Infolists\Components\TextEntry::make('categorie_libelle')
                                    ->label('Catégorie')
                                    ->badge(),

                                Infolists\Components\TextEntry::make('date_depense')
                                    ->label('Date de Dépense')
                                    ->date('d/m/Y'),
                            ]),

                        Infolists\Components\TextEntry::make('libelle')
                            ->label('Libellé'),

                        Infolists\Components\TextEntry::make('description')
                            ->label('Description')
                            ->visible(fn($record) => !empty($record->description)),
                    ]),

                Infolists\Components\Section::make('Montants')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('montant_ht')
                                    ->label('Montant HT')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('montant_tva')
                                    ->label('TVA')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('montant_ttc')
                                    ->label('Montant TTC')
                                    ->numeric(2)
                                    ->suffix(' FCFA')
                                    ->weight('bold'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Paiement')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('statut_label')
                                    ->label('Statut')
                                    ->badge()
                                    ->color(fn($record) => $record->statut_color),

                                Infolists\Components\TextEntry::make('date_paiement')
                                    ->label('Date de Paiement')
                                    ->date('d/m/Y')
                                    ->visible(fn($record) => !empty($record->date_paiement)),
                            ]),

                        Infolists\Components\TextEntry::make('reference_paiement')
                            ->label('Référence de Paiement')
                            ->visible(fn($record) => !empty($record->reference_paiement)),
                    ]),
            ]);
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
            'index' => Pages\ListDepenses::route('/'),
            'create' => Pages\CreateDepense::route('/create'),
            'view' => Pages\ViewDepense::route('/{record}'),
            'edit' => Pages\EditDepense::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['fournisseur', 'modePaiement', 'approbateur']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::enAttente()->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

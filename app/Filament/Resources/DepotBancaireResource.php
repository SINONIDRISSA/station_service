<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepotBancaireResource\Pages;
use App\Models\DepotBancaire;
use App\Models\Banque;
use App\Models\User;
use App\Models\Vente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Colors\Color;

class DepotBancaireResource extends Resource
{
    protected static ?string $model = DepotBancaire::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Dépôts Bancaires';

    protected static ?string $pluralModelLabel = 'Dépôts Bancaires';

    protected static ?string $modelLabel = 'Dépôt Bancaire';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Générales')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('Gérant')
                                    ->options(User::where('type_utilisateur', 'gerant')->pluck('name', 'id'))
                                    ->default(function () {
                                        $user = Filament::auth()->user();
                                        return $user ? $user->id : null;
                                    })
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('banque_id')
                                    ->label('Banque')
                                    ->options(Banque::pluck('nom', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\TextInput::make('numero_depot')
                                    ->label('Numéro de Dépôt')
                                    ->disabled()
                                    ->default(fn() => (new DepotBancaire)->genererNumeroDepot()),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('date_depot')
                                    ->label('Date de Dépôt')
                                    ->default(now())
                                    ->required(),

                                Forms\Components\TimePicker::make('heure_depot')
                                    ->label('Heure de Dépôt')
                                    ->default(now()->format('H:i'))
                                    ->required(),
                            ]),
                    ]),

                Forms\Components\Section::make('Période et Montants')
                    ->schema([
                        Forms\Components\Select::make('type_periode')
                            ->label('Type de Période')
                            ->options([
                                'jour' => 'Journalière',
                                'semaine' => 'Hebdomadaire',
                                'mois' => 'Mensuelle',
                            ])
                            ->default('jour')
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn($state, callable $set) => [
                                $set('periode_debut', null),
                                $set('periode_fin', null),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('periode_debut')
                                    ->label('Début de Période')
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && $get('type_periode')) {
                                            $debut = Carbon::parse($state);
                                            $fin = match ($get('type_periode')) {
                                                'jour' => $debut->copy(),
                                                'semaine' => $debut->copy()->endOfWeek(),
                                                'mois' => $debut->copy()->endOfMonth(),
                                                default => $debut->copy(),
                                            };
                                            $set('periode_fin', $fin->format('Y-m-d'));
                                        }
                                    }),

                                Forms\Components\DatePicker::make('periode_fin')
                                    ->label('Fin de Période')
                                    ->required(),
                            ]),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('montant_depose')
                                    ->label('Montant Déposé')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required()
                                    ->reactive(),

                                Forms\Components\TextInput::make('recette_calculee')
                                    ->label('Recette Calculée')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('ecart_montant')
                                    ->label('Écart')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->disabled()
                                    ->dehydrated(),
                            ]),

                        Forms\Components\Textarea::make('justification_ecart')
                            ->label('Justification de l\'Écart')
                            ->rows(2)
                            ->visible(fn(callable $get) => abs((float)$get('ecart_montant')) > 0.01),
                    ]),

                Forms\Components\Section::make('Détails Bancaires')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('numero_compte')
                                    ->label('Numéro de Compte'),

                                Forms\Components\TextInput::make('numero_bordereau')
                                    ->label('Numéro de Bordereau'),
                            ]),
                    ]),

                Forms\Components\Section::make('Justificatifs')
                    ->schema([
                        Forms\Components\FileUpload::make('fiche_depot_path')
                            ->label('Fiche de Dépôt')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->directory('justificatifs/fiches-depot')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('bordereau_remise_path')
                            ->label('Bordereau de Remise')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->directory('justificatifs/bordereaux')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('recu_banque_path')
                            ->label('Reçu de la Banque')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->directory('justificatifs/recus-banque')
                            ->visibility('private'),
                    ]),

                Forms\Components\Section::make('Statut et Validation')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('statut')
                                    ->label('Statut')
                                    ->options([
                                        'en_preparation' => 'En préparation',
                                        'depose' => 'Déposé',
                                        'valide' => 'Validé',
                                        'rejete' => 'Rejeté',
                                    ])
                                    ->default('en_preparation')
                                    ->required(),

                                Forms\Components\Select::make('valide_par')
                                    ->label('Validé par')
                                    ->options(User::where('type_utilisateur', 'admin')->pluck('name', 'id'))
                                    ->searchable()
                                    ->visible(fn(callable $get) => in_array($get('statut'), ['valide', 'rejete'])),
                            ]),

                        Forms\Components\Textarea::make('observations')
                            ->label('Observations')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_depot')
                    ->label('N° Dépôt')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_depot')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Gérant')
                    ->searchable(),

                Tables\Columns\TextColumn::make('banque.nom')
                    ->label('Banque')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type_periode_label')
                    ->label('Période')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Journalière' => 'success',
                        'Hebdomadaire' => 'warning',
                        'Mensuelle' => 'primary',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('periode_label')
                    ->label('Dates'),

                Tables\Columns\TextColumn::make('montant_depose')
                    ->label('Montant Déposé')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('recette_calculee')
                    ->label('Recette Calculée')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('ecart_montant')
                    ->label('Écart')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->color(fn($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'secondary')),

                Tables\Columns\TextColumn::make('statut_label')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(DepotBancaire $record): string => $record->statut_color),

                Tables\Columns\IconColumn::make('has_justificatifs')
                    ->label('Justificatifs')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-check')
                    ->falseIcon('heroicon-o-document-minus')
                    ->state(fn(DepotBancaire $record): bool => $record->hasJustificatifs()),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'en_preparation' => 'En préparation',
                        'depose' => 'Déposé',
                        'valide' => 'Validé',
                        'rejete' => 'Rejeté',
                    ]),

                SelectFilter::make('type_periode')
                    ->label('Type de Période')
                    ->options([
                        'jour' => 'Journalière',
                        'semaine' => 'Hebdomadaire',
                        'mois' => 'Mensuelle',
                    ]),

                SelectFilter::make('banque_id')
                    ->label('Banque')
                    ->options(Banque::pluck('nom', 'id')),

                Filter::make('date_depot')
                    ->form([
                        DatePicker::make('date_debut')->label('Date début'),
                        DatePicker::make('date_fin')->label('Date fin'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_debut'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date_depot', '>=', $date),
                            )
                            ->when(
                                $data['date_fin'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date_depot', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['date_debut'] ?? null) {
                            $indicators['date_debut'] = 'Dépôt depuis: ' . Carbon::parse($data['date_debut'])->format('d/m/Y');
                        }
                        if ($data['date_fin'] ?? null) {
                            $indicators['date_fin'] = 'Dépôt jusqu\'au: ' . Carbon::parse($data['date_fin'])->format('d/m/Y');
                        }
                        return $indicators;
                    }),

                Tables\Filters\TernaryFilter::make('avec_ecarts')
                    ->label('Avec écarts')
                    ->queries(
                        true: fn(Builder $query) => $query->avecEcarts(),
                        false: fn(Builder $query) => $query->where(function ($q) {
                            $q->whereNull('ecart_montant')->orWhere('ecart_montant', 0);
                        }),
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('calculer_recette')
                    ->label('Calculer Recette')
                    ->icon('heroicon-o-calculator')
                    ->action(function (DepotBancaire $record) {
                        $record->calculerRecettePeriode();
                        $record->save();
                    })
                    ->requiresConfirmation()
                    ->visible(fn(DepotBancaire $record) => in_array($record->statut, ['en_preparation', 'depose'])),

                Tables\Actions\Action::make('valider')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (DepotBancaire $record) {
                        $record->update([
                            'statut' => 'valide',
                            'valide_par' => Filament::auth()->id(),
                            'date_validation' => now(),
                        ]);
                    })
                    ->requiresConfirmation()
                    ->visible(fn(DepotBancaire $record) => $record->statut === 'depose'),

                Tables\Actions\Action::make('rejeter')
                    ->label('Rejeter')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Forms\Components\Textarea::make('observations')
                            ->label('Motif de rejet')
                            ->required(),
                    ])
                    ->action(function (DepotBancaire $record, array $data) {
                        $record->update([
                            'statut' => 'rejete',
                            'valide_par' => Filament::auth()->id(),
                            'date_validation' => now(),
                            'observations' => $data['observations'],
                        ]);
                    })
                    ->visible(fn(DepotBancaire $record) => $record->statut === 'depose'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn() => Filament::auth()->user()?->type_utilisateur === 'admin'),
                ]),
            ])
            ->defaultSort('date_depot', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informations Générales')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('numero_depot')
                                    ->label('Numéro de Dépôt'),

                                Infolists\Components\TextEntry::make('user.name')
                                    ->label('Gérant'),

                                Infolists\Components\TextEntry::make('banque.nom')
                                    ->label('Banque'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('date_depot')
                                    ->label('Date de Dépôt')
                                    ->date('d/m/Y'),

                                Infolists\Components\TextEntry::make('heure_depot')
                                    ->label('Heure de Dépôt')
                                    ->time('H:i'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Période et Montants')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('type_periode_label')
                                    ->label('Type de Période')
                                    ->badge(),

                                Infolists\Components\TextEntry::make('periode_debut')
                                    ->label('Début')
                                    ->date('d/m/Y'),

                                Infolists\Components\TextEntry::make('periode_fin')
                                    ->label('Fin')
                                    ->date('d/m/Y'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('montant_depose')
                                    ->label('Montant Déposé')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('recette_calculee')
                                    ->label('Recette Calculée')
                                    ->numeric(2)
                                    ->suffix(' FCFA'),

                                Infolists\Components\TextEntry::make('ecart_montant')
                                    ->label('Écart')
                                    ->numeric(2)
                                    ->suffix(' FCFA')
                                    ->color(fn($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'secondary')),
                            ]),

                        Infolists\Components\TextEntry::make('justification_ecart')
                            ->label('Justification de l\'Écart')
                            ->visible(fn($record) => !empty($record->justification_ecart)),
                    ]),

                Infolists\Components\Section::make('Statut et Validation')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('statut_label')
                                    ->label('Statut')
                                    ->badge()
                                    ->color(fn($record) => $record->statut_color),

                                Infolists\Components\TextEntry::make('validateur.name')
                                    ->label('Validé par')
                                    ->visible(fn($record) => !empty($record->valide_par)),
                            ]),

                        Infolists\Components\TextEntry::make('date_validation')
                            ->label('Date de Validation')
                            ->dateTime('d/m/Y H:i')
                            ->visible(fn($record) => !empty($record->date_validation)),

                        Infolists\Components\TextEntry::make('observations')
                            ->label('Observations')
                            ->visible(fn($record) => !empty($record->observations)),
                    ]),

                Infolists\Components\Section::make('Justificatifs')
                    ->schema([
                        Infolists\Components\ImageEntry::make('fiche_depot_path')
                            ->label('Fiche de Dépôt')
                            ->visible(fn($record) => !empty($record->fiche_depot_path)),

                        Infolists\Components\ImageEntry::make('bordereau_remise_path')
                            ->label('Bordereau de Remise')
                            ->visible(fn($record) => !empty($record->bordereau_remise_path)),

                        Infolists\Components\ImageEntry::make('recu_banque_path')
                            ->label('Reçu de la Banque')
                            ->visible(fn($record) => !empty($record->recu_banque_path)),
                    ])
                    ->visible(fn($record) => $record->hasJustificatifs()),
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
            'index' => Pages\ListDepotBancaires::route('/'),
            'create' => Pages\CreateDepotBancaire::route('/create'),
            'view' => Pages\ViewDepotBancaire::route('/{record}'),
            'edit' => Pages\EditDepotBancaire::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'banque', 'validateur']);
    }
}

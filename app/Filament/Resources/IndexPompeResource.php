<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndexPompeResource\Pages;
use App\Models\IndexPompe;
use App\Models\Pompe;
use App\Models\User;
use App\Models\Equipe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\TextInput;
use Carbon\Carbon;

class IndexPompeResource extends Resource
{
    protected static ?string $model = IndexPompe::class;
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Ventes journalières';
    protected static ?string $modelLabel = 'Ventes journalières';
    protected static ?string $pluralModelLabel = 'Ventes journalières';
    protected static ?string $navigationGroup = 'Gestion des Ventes';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Service Info')
                    ->schema([
                        // VERSION ULTRA SIMPLE - PAS DE PRELOAD
                        Select::make('pompe_id')
                            ->label('Pompe')
                            ->relationship('pompe', 'nom')
                            ->searchable()
                            ->required(),

                        Select::make('cuve_id')
                            ->label('Cuve concernée')
                            ->relationship('cuve', 'nom')
                            ->searchable()
                            ->required(),

                        TextInput::make('niveau_cuve')
                            ->label('Niveau cuve (litres)')
                            ->numeric()
                            ->required(),

                        // APPROCHE SIMPLE POUR POMPISTE
                        Select::make('pompiste_id')
                            ->label('Pompiste')
                            ->relationship('pompiste', 'name')
                            ->searchable()
                            ->required(),

                        // APPROCHE SIMPLE POUR EQUIPE
                        Select::make('equipe_id')
                            ->label('Équipe')
                            ->relationship('equipe', 'nom')
                            ->searchable()
                            ->required(),

                        DatePicker::make('date_service')
                            ->label('Date')
                            ->required()
                            ->default(Carbon::today()),

                        TimePicker::make('heure_debut')
                            ->label('Heure début')
                            ->required()
                            ->default('08:00'),

                        TextInput::make('index_debut')
                            ->label('Index début')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // VERSION SIMPLE - PAS DE QUERY CUSTOM
            ->columns([
                TextColumn::make('date_service')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('pompe.nom')
                    ->label('Pompe')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pompiste.name')
                    ->label('Pompiste')
                    ->searchable(),

                TextColumn::make('heure_debut')
                    ->label('Début')
                    ->time('H:i'),

                TextColumn::make('heure_fin')
                    ->label('Fin')
                    ->time('H:i')
                    ->placeholder('En cours'),

                TextColumn::make('litres_vendus')
                    ->label('Litres')
                    ->suffix(' L')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('-'),

                TextColumn::make('recette_theorique')
                    ->label('Recette th.')
                    ->suffix(' CFA')
                    ->numeric(decimalPlaces: 0)
                    ->placeholder('-'),

                TextColumn::make('ecart_recette')
                    ->label('Écart')
                    ->suffix(' CFA')
                    ->numeric(decimalPlaces: 0)
                    ->placeholder('-')
                    ->color(fn ($record) => match (true) {
                        $record->ecart_recette === null => 'gray',
                        abs($record->ecart_recette) <= 50 => 'success',
                        abs($record->ecart_recette) <= 100 => 'warning',
                        default => 'danger',
                    }),

                TextColumn::make('statut')
                    ->label('Statut Service')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en_cours' => 'warning',
                        'termine' => 'success',
                        'suspendu' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('date_aujourdhui')
                    ->label("Aujourd'hui")
                    ->query(fn (Builder $query): Builder => $query->whereDate('date_service', today()))
                    ->default(),
            ])
            ->defaultSort('date_service', 'desc')
            ->defaultPaginationPageOption(10) // ENCORE MOINS
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIndexPompes::route('/'),
            'create' => Pages\CreateIndexPompe::route('/create'),
            'edit' => Pages\EditIndexPompe::route('/{record}/edit'),
            'cloture-rapide' => Pages\ClotureRapide::route('/cloture-rapide'),
        ];
    }
}

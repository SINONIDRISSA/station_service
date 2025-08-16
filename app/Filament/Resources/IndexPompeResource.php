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
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\TextInput;
use Carbon\Carbon;

class IndexPompeResource extends Resource
{
    protected static ?string $model = IndexPompe::class;
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Index Pompes';
    protected static ?string $modelLabel = 'Index Pompe';
    protected static ?string $pluralModelLabel = 'Index Pompes';
    protected static ?string $navigationGroup = 'Gestion des Ventes';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Service Info')
                    ->schema([
                        Select::make('pompe_id')
                            ->label('Pompe')
                            ->options(fn () => DB::table('pompes')->limit(10)->pluck('nom', 'id'))
                            ->required(),

                        Select::make('pompiste_id')
                            ->label('Pompiste')
                            ->options(fn () => DB::table('users')->where('type_utilisateur', 'pompiste')->limit(10)->pluck('name', 'id'))
                            ->required(),

                        Select::make('equipe_id')
                            ->label('Équipe')
                            ->options(fn () => DB::table('equipes')->where('actif', 'actif')->pluck('nom', 'id'))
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
            ->query(IndexPompe::query()->with(['pompe', 'pompiste', 'equipe', 'nouveauValidateur'])->limit(50))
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
                    ->numeric(decimalPlaces: 3)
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

                TextColumn::make('statut_validation')
                    ->label('Validation')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en_attente' => 'gray',
                        'valide' => 'success',
                        'en_revision' => 'warning',
                        'rejete' => 'danger',
                        default => 'gray',
                    })
                    ->placeholder('En attente'),

                TextColumn::make('nouveauValidateur.name')
                    ->label('Validé par')
                    ->placeholder('Non validé')
                    ->size('sm'),

                TextColumn::make('heure_validation')
                    ->label('Validé le')
                    ->dateTime('d/m H:i')
                    ->placeholder('Non validé')
                    ->size('sm'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en_cours' => 'En cours',
                        'termine' => 'Terminé',
                        'suspendu' => 'Suspendu',
                    ]),
                Tables\Filters\SelectFilter::make('statut_validation')
                    ->options([
                        'en_attente' => 'En attente',
                        'valide' => 'Validé',
                        'en_revision' => 'En révision',
                        'rejete' => 'Rejeté',
                    ]),
                Tables\Filters\Filter::make('ecarts_importants')
                    ->label('Écarts > 50 CFA')
                    ->query(fn (Builder $query): Builder => $query->whereRaw('ABS(ecart_recette) > 50')),
                Tables\Filters\Filter::make('date_aujourdhui')
                    ->label("Aujourd'hui")
                    ->query(fn (Builder $query): Builder => $query->whereDate('date_service', today()))
                    ->default(),
            ])
            ->defaultSort('date_service', 'desc')
            ->defaultPaginationPageOption(25)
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

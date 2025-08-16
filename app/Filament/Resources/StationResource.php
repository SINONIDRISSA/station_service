<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StationResource\Pages;
use App\Models\Station;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Stations';

    protected static ?string $pluralModelLabel = 'Stations';

    protected static ?string $modelLabel = 'Station';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        // Seuls les superadmin et administrateur peuvent gérer les stations
        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Générales')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom de la Station')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ex: Station Ouagadougou Centre'),

                                Forms\Components\TextInput::make('code')
                                    ->label('Code Station')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(10)
                                    ->placeholder('Ex: OUG01')
                                    ->uppercase(),
                            ]),

                        Forms\Components\Textarea::make('adresse')
                            ->label('Adresse')
                            ->required()
                            ->rows(3)
                            ->placeholder('Adresse complète de la station'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('telephone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->placeholder('+226 25 30 40 50'),

                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->placeholder('station@yerbatop.bf'),
                            ]),
                    ]),

                Forms\Components\Section::make('Responsable')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('responsable_nom')
                                    ->label('Nom du Responsable')
                                    ->required()
                                    ->placeholder('OUEDRAOGO Moussa'),

                                Forms\Components\TextInput::make('responsable_telephone')
                                    ->label('Téléphone Responsable')
                                    ->required()
                                    ->tel()
                                    ->placeholder('+226 70 12 34 56'),
                            ]),
                    ]),

                Forms\Components\Section::make('Configuration')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Toggle::make('active')
                                    ->label('Station Active')
                                    ->default(true),

                                Forms\Components\DateTimePicker::make('date_ouverture')
                                    ->label('Date d\'Ouverture')
                                    ->default(now()),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('latitude')
                                    ->label('Latitude')
                                    ->numeric()
                                    ->step(0.00000001)
                                    ->placeholder('12.3714277'),

                                Forms\Components\TextInput::make('longitude')
                                    ->label('Longitude')
                                    ->numeric()
                                    ->step(0.00000001)
                                    ->placeholder('-1.5196603'),
                            ]),

                        Forms\Components\KeyValue::make('configuration')
                            ->label('Configuration')
                            ->keyLabel('Paramètre')
                            ->valueLabel('Valeur')
                            ->helperText('Paramètres spécifiques à la station')
                            ->default([
                                'devise' => 'XOF',
                                'langue' => 'fr',
                                'timezone' => 'Africa/Ouagadougou'
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('responsable_nom')
                    ->label('Responsable')
                    ->searchable(),

                Tables\Columns\TextColumn::make('adresse')
                    ->label('Ville')
                    ->getStateUsing(fn($record) => explode(',', $record->adresse)[0] ?? $record->adresse)
                    ->searchable(),

                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->icon('heroicon-m-phone'),

                Tables\Columns\IconColumn::make('active')
                    ->label('Active')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('date_ouverture')
                    ->label('Ouverture')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Utilisateurs')
                    ->counts('users')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active')
                    ->label('Statut')
                    ->placeholder('Toutes les stations')
                    ->trueLabel('Stations actives')
                    ->falseLabel('Stations inactives'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('nom');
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
            'index' => Pages\ListStations::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit' => Pages\EditStation::route('/{record}/edit'),
        ];
    }
}

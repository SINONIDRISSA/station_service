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

class IndexPompeResourceSimple extends Resource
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
                        Select::make('pompe_id')
                            ->label('Pompe')
                            ->options(fn () => DB::table('pompes')->limit(10)->pluck('nom', 'id'))
                            ->required(),

                        Select::make('pompiste_id')
                            ->label('Pompiste')
                            ->options(fn () => DB::table('users')->where('type_utilisateur', 'pompiste')->limit(10)->pluck('name', 'id'))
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
            ->query(IndexPompe::query()->limit(25))
            ->columns([
                TextColumn::make('date_service')
                    ->label('Date')
                    ->date('d/m/Y'),

                TextColumn::make('heure_debut')
                    ->label('Heure')
                    ->time('H:i'),

                TextColumn::make('index_debut')
                    ->label('Index')
                    ->suffix(' L'),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge(),
            ])
            ->defaultPaginationPageOption(10)
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIndexPompes::route('/'),
            'create' => Pages\CreateIndexPompe::route('/create'),
            'edit' => Pages\EditIndexPompe::route('/{record}/edit'),
        ];
    }
}

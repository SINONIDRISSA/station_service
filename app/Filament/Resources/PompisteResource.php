<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PompisteResource\Pages;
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
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;

class PompisteResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Pompistes';

    protected static ?string $modelLabel = 'Pompiste';

    protected static ?string $pluralModelLabel = 'Pompistes';

    protected static ?string $navigationGroup = 'Gestion du Personnel';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type_utilisateur', 'pompiste');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations Personnelles')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom complet')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('firstname')
                            ->label('Prénoms')
                            ->maxLength(255),

                        TextInput::make('telephone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),

                        Select::make('sexe')
                            ->label('Sexe')
                            ->options([
                                'M' => 'Masculin',
                                'F' => 'Féminin',
                            ])
                            ->required(),

                        DatePicker::make('birthdate')
                            ->label('Date de naissance')
                            ->displayFormat('d/m/Y'),

                        FileUpload::make('image')
                            ->label('Photo')
                            ->image()
                            ->directory('pompistes')
                            ->visibility('public'),
                    ])
                    ->columns(2),

                Section::make('Informations Professionnelles')
                    ->schema([
                        TextInput::make('numero_pompiste')
                            ->label('Numéro Pompiste')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->placeholder('Ex: P001'),

                        Select::make('equipe_id')
                            ->label('Équipe assignée')
                            ->relationship('equipe', 'nom')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('nom')
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Forms\Components\Hidden::make('type_utilisateur')
                            ->default('pompiste'),

                        Toggle::make('actif')
                            ->label('Actif')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Accès (Optionnel)')
                    ->schema([
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255)
                            ->helperText('Optionnel - pour suivi uniquement'),

                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                            ->dehydrated(fn($state) => filled($state))
                            ->helperText('Optionnel - laissez vide si pas d\'accès requis'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_pompiste')
                    ->label('N° Pompiste')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->color('primary'),

                TextColumn::make('name')
                    ->label('Nom complet')
                    ->sortable()
                    ->searchable()
                    ->description(fn($record) => $record->firstname),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->searchable(),

                TextColumn::make('equipe.nom')
                    ->label('Équipe')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('sexe')
                    ->label('Sexe')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'M' => 'blue',
                        'F' => 'pink',
                        default => 'gray',
                    }),

                BadgeColumn::make('actif')
                    ->label('Statut')
                    ->getStateUsing(fn($record) => $record->actif === '1' ? 'Actif' : 'Inactif')
                    ->colors([
                        'success' => 'Actif',
                        'danger' => 'Inactif',
                    ]),

                TextColumn::make('ventes_count')
                    ->label('Ventes')
                    ->counts('ventes')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('equipe_id')
                    ->label('Équipe')
                    ->relationship('equipe', 'nom'),

                Tables\Filters\SelectFilter::make('sexe')
                    ->label('Sexe')
                    ->options([
                        'M' => 'Masculin',
                        'F' => 'Féminin',
                    ]),

                Tables\Filters\SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        '1' => 'Actif',
                        '0' => 'Inactif',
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPompistes::route('/'),
            'create' => Pages\CreatePompiste::route('/create'),
            'view' => Pages\ViewPompiste::route('/{record}'),
            'edit' => Pages\EditPompiste::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('type_utilisateur', 'pompiste')->count();
    }
}

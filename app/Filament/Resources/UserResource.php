<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use App\Models\Role;
use App\Models\Secteur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Utilisateurs';

    protected static ?string $modelLabel = 'Utilisateur';

    protected static ?string $pluralModelLabel = 'Utilisateurs';

    /**
     * Détermine si l'utilisateur peut voir cette ressource dans la navigation
     */
    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // Seuls les superadmin et administrateur peuvent gérer les utilisateurs
        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut créer un enregistrement
     */
    public static function canCreate(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut voir un enregistrement
     */
    public static function canView($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut modifier un enregistrement
     */
    public static function canEdit($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['superadmin', 'administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut supprimer un enregistrement
     */
    public static function canDelete($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // Seul le superadmin peut supprimer des utilisateurs
        return $user->hasRole('superadmin');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations personnelles')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('firstname')
                            ->label('Prénom')
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('telephone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),

                        Select::make('sexe')
                            ->label('Sexe')
                            ->options([
                                'masculin' => 'Masculin',
                                'feminin' => 'Féminin',
                            ]),

                        DatePicker::make('birthdate')
                            ->label('Date de naissance'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informations de connexion')
                    ->schema([
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->dehydrateStateUsing(fn ($state) => $state ? Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->maxLength(255),

                        Select::make('actif')
                            ->label('Statut')
                            ->options([
                                '1' => 'Actif',
                                '0' => 'Inactif',
                            ])
                            ->default('1')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Affectations')
                    ->schema([
                        Select::make('secteur_id')
                            ->label('Secteur')
                            ->relationship('secteur', 'nom')
                            ->required()
                            ->createOptionForm([
                                TextInput::make('nom')
                                    ->label('Nom du secteur')
                                    ->required(),
                                Select::make('actif')
                                    ->label('Statut')
                                    ->options([
                                        'actif' => 'Actif',
                                        'inactif' => 'Inactif',
                                    ])
                                    ->default('actif')
                                    ->required(),
                            ]),

                        Select::make('roles')
                            ->label('Rôles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->required()
                            ->options(function () {
                                return Role::all()->pluck('name', 'id')->map(function ($name, $id) {
                                    $role = Role::find($id);
                                    return $name . ' - ' . $role->description;
                                });
                            })
                            ->helperText('Sélectionnez un ou plusieurs rôles pour cet utilisateur'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('firstname')
                    ->label('Prénom')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('telephone')
                    ->label('Téléphone'),

                BadgeColumn::make('actif')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => $state === '1' ? 'Actif' : 'Inactif')
                    ->colors([
                        'success' => '1',
                        'danger' => '0',
                    ]),

                TextColumn::make('secteur.nom')
                    ->label('Secteur')
                    ->sortable(),

                TextColumn::make('roles.name')
                    ->label('Rôles')
                    ->badge()
                    ->separator(', '),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        '1' => 'Actif',
                        '0' => 'Inactif',
                    ]),

                Tables\Filters\SelectFilter::make('roles')
                    ->label('Rôle')
                    ->relationship('roles', 'name')
                    ->multiple(),

                Tables\Filters\SelectFilter::make('secteur')
                    ->label('Secteur')
                    ->relationship('secteur', 'nom'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

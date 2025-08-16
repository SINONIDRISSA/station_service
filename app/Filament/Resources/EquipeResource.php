<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EquipeResource\Pages;
use App\Models\Equipe;
use App\Models\User;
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

class EquipeResource extends Resource
{
    protected static ?string $model = Equipe::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Équipes de Travail';

    protected static ?string $modelLabel = 'Équipe';

    protected static ?string $pluralModelLabel = 'Équipes de Travail';

    protected static ?string $navigationGroup = 'Gestion des Équipes & Horaires';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant', 'chef_equipe']);
    }

    public static function canCreate(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant']);
    }

    public static function canEdit($record): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return false;
        return $user->hasAnyRole(['superadmin', 'administrateur', 'gestionnaire', 'gerant']);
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

                Section::make('🏷️ Identification de l\'équipe')
                    ->description('Informations de base sur l\'équipe')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->label('Nom de l\'équipe')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Équipe du Matin'),

                                Forms\Components\Select::make('chef_equipe_id')
                                    ->label('Chef d\'équipe')
                                    ->relationship('chefEquipe', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Sélectionnez le responsable de cette équipe'),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->maxLength(500)
                            ->placeholder('Description des tâches et responsabilités de l\'équipe')
                            ->helperText('Description optionnelle de l\'équipe et ses missions'),
                    ]),

                Section::make('⏰ Horaires de travail')
                    ->description('Définition des créneaux horaires')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TimePicker::make('heure_debut')
                                    ->label('Heure de début')
                                    ->required()
                                    ->format('H:i')
                                    ->placeholder('08:00'),

                                Forms\Components\TimePicker::make('heure_fin')
                                    ->label('Heure de fin')
                                    ->required()
                                    ->format('H:i')
                                    ->placeholder('16:00'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\TimePicker::make('pause_debut')
                                    ->label('Début de pause')
                                    ->format('H:i')
                                    ->placeholder('12:00'),

                                Forms\Components\TimePicker::make('pause_fin')
                                    ->label('Fin de pause')
                                    ->format('H:i')
                                    ->placeholder('13:00'),
                            ]),
                    ]),

                Section::make('📅 Jours de travail')
                    ->description('Sélection des jours de la semaine')
                    ->schema([
                        Forms\Components\CheckboxList::make('jours_travail')
                            ->label('Jours de travail')
                            ->options([
                                'lundi' => 'Lundi',
                                'mardi' => 'Mardi',
                                'mercredi' => 'Mercredi',
                                'jeudi' => 'Jeudi',
                                'vendredi' => 'Vendredi',
                                'samedi' => 'Samedi',
                                'dimanche' => 'Dimanche',
                            ])
                            ->columns(4)
                            ->gridDirection('row')
                            ->default(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']),
                    ]),

                Section::make('🔧 Statut')
                    ->description('État de l\'équipe')
                    ->schema([
                        Forms\Components\Select::make('actif')
                            ->label('Statut')
                            ->options([
                                'actif' => '✅ Active',
                                'inactive' => '❌ Inactive',
                                'en_formation' => '📚 En formation',
                                'conge' => '🏖️ En congé',
                            ])
                            ->default('actif')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom de l\'équipe')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),

                TextColumn::make('chefEquipe.name')
                    ->label('Chef d\'équipe')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('horaires')
                    ->label('Horaires')
                    ->getStateUsing(function ($record) {
                        $debut = $record->heure_debut ? substr($record->heure_debut, 0, 5) : '';
                        $fin = $record->heure_fin ? substr($record->heure_fin, 0, 5) : '';
                        return $debut && $fin ? "{$debut} - {$fin}" : '-';
                    }),

                TextColumn::make('pause')
                    ->label('Pause')
                    ->getStateUsing(function ($record) {
                        $debut = $record->pause_debut ? substr($record->pause_debut, 0, 5) : '';
                        $fin = $record->pause_fin ? substr($record->pause_fin, 0, 5) : '';
                        return $debut && $fin ? "{$debut} - {$fin}" : 'Aucune';
                    }),

                TextColumn::make('jours_travail_formatted')
                    ->label('Jours de travail')
                    ->getStateUsing(function ($record) {
                        if (!$record->jours_travail) return 'Non défini';
                        
                        $jours = is_string($record->jours_travail) 
                            ? json_decode($record->jours_travail, true) 
                            : $record->jours_travail;
                            
                        if (!is_array($jours)) return 'Non défini';
                        
                        $abreviations = [
                            'lundi' => 'Lun',
                            'mardi' => 'Mar', 
                            'mercredi' => 'Mer',
                            'jeudi' => 'Jeu',
                            'vendredi' => 'Ven',
                            'samedi' => 'Sam',
                            'dimanche' => 'Dim'
                        ];
                        
                        return collect($jours)
                            ->map(fn($jour) => $abreviations[$jour] ?? $jour)
                            ->join(', ');
                    })
                    ->limit(20),

                TextColumn::make('membres_count')
                    ->label('Membres')
                    ->getStateUsing(function ($record) {
                        // Compter les pompistes assignés à cette équipe
                        return $record->pompistes()->count();
                    })
                    ->badge()
                    ->color('success'),

                BadgeColumn::make('actif')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'actif' => 'Active',
                        'inactive' => 'Inactive',
                        'en_formation' => 'En formation',
                        'conge' => 'En congé',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'actif',
                        'danger' => 'inactive',
                        'warning' => 'en_formation',
                        'info' => 'conge',
                    ]),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('actif')
                    ->label('Statut')
                    ->options([
                        'actif' => 'Active',
                        'inactive' => 'Inactive',
                        'en_formation' => 'En formation',
                        'conge' => 'En congé',
                    ]),

                Tables\Filters\SelectFilter::make('chef_equipe_id')
                    ->label('Chef d\'équipe')
                    ->relationship('chefEquipe', 'name')
                    ->searchable()
                    ->preload(),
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
            'index' => Pages\ListEquipes::route('/'),
            'create' => Pages\CreateEquipe::route('/create'),
            'edit' => Pages\EditEquipe::route('/{record}/edit'),
        ];
    }
}

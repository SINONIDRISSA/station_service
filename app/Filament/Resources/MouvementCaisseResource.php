<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MouvementCaisseResource\Pages;
use App\Models\MouvementCaisse;
use App\Models\Caisse;
use App\Models\ModeDePaiement;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class MouvementCaisseResource extends Resource
{
    protected static ?string $model = MouvementCaisse::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Mouvements de Caisse';

    protected static ?string $pluralModelLabel = 'Mouvements de Caisse';

    protected static ?string $modelLabel = 'Mouvement de Caisse';

    protected static ?string $navigationGroup = 'Gestion Financière';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du Mouvement')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('caisse_id')
                                    ->label('Caisse')
                                    ->options(Caisse::active()->pluck('nom', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('type_mouvement')
                                    ->label('Type de Mouvement')
                                    ->options([
                                        'entree' => 'Entrée',
                                        'sortie' => 'Sortie',
                                    ])
                                    ->required()
                                    ->reactive(),

                                Forms\Components\TextInput::make('montant')
                                    ->label('Montant')
                                    ->numeric()
                                    ->suffix('FCFA')
                                    ->required()
                                    ->minValue(0.01),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('categorie')
                                    ->label('Catégorie')
                                    ->options([
                                        'vente' => 'Vente',
                                        'depense' => 'Dépense',
                                        'transfert' => 'Transfert',
                                        'ajustement' => 'Ajustement',
                                        'correction' => 'Correction',
                                        'remboursement' => 'Remboursement',
                                        'autre' => 'Autre',
                                    ])
                                    ->required(),

                                Forms\Components\Select::make('mode_paiement_id')
                                    ->label('Mode de Paiement')
                                    ->options(ModeDePaiement::pluck('nom', 'id'))
                                    ->searchable(),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->required()
                            ->rows(3)
                            ->placeholder('Description détaillée du mouvement'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('reference_externe')
                                    ->label('Référence Externe')
                                    ->placeholder('Numéro de facture, reçu, etc.'),

                                Forms\Components\Select::make('utilisateur_id')
                                    ->label('Utilisateur')
                                    ->options(User::pluck('name', 'id'))
                                    ->default(fn() => Auth::id())
                                    ->required()
                                    ->searchable(),
                            ]),
                    ]),

                Forms\Components\Section::make('Validation et Traçabilité')
                    ->schema([
                        Forms\Components\Toggle::make('valide')
                            ->label('Mouvement Validé')
                            ->default(false),

                        Forms\Components\Select::make('validateur_id')
                            ->label('Validateur')
                            ->options(User::whereIn('type_utilisateur', ['gerant', 'comptable'])
                                ->pluck('name', 'id'))
                            ->searchable(),

                        Forms\Components\DateTimePicker::make('date_validation')
                            ->label('Date de Validation'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(2),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_mouvement')
                    ->label('N° Mouvement')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('caisse.nom')
                    ->label('Caisse')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type_libelle')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Entrée' => 'success',
                        'Sortie' => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('montant')
                    ->label('Montant')
                    ->numeric(2)
                    ->suffix(' FCFA')
                    ->alignEnd()
                    ->sortable()
                    ->color(fn(MouvementCaisse $record): string => 
                        $record->type_mouvement === 'entree' ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('categorie_libelle')
                    ->label('Catégorie')
                    ->badge(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('mode_paiement.nom')
                    ->label('Mode de Paiement')
                    ->badge(),

                Tables\Columns\IconColumn::make('valide')
                    ->label('Validé')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning'),

                Tables\Columns\TextColumn::make('utilisateur.name')
                    ->label('Utilisateur')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type_mouvement')
                    ->label('Type')
                    ->options([
                        'entree' => 'Entrée',
                        'sortie' => 'Sortie',
                    ]),

                SelectFilter::make('categorie')
                    ->label('Catégorie')
                    ->options([
                        'vente' => 'Vente',
                        'depense' => 'Dépense',
                        'transfert' => 'Transfert',
                        'ajustement' => 'Ajustement',
                        'correction' => 'Correction',
                        'remboursement' => 'Remboursement',
                        'autre' => 'Autre',
                    ]),

                SelectFilter::make('caisse_id')
                    ->label('Caisse')
                    ->options(Caisse::pluck('nom', 'id')),

                Tables\Filters\TernaryFilter::make('valide')
                    ->label('Validé'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn(MouvementCaisse $record) => !$record->valide),

                Tables\Actions\Action::make('valider')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn(MouvementCaisse $record) => !$record->valide && 
                        in_array(Auth::user()?->type_utilisateur, ['gerant', 'comptable']))
                    ->action(function (MouvementCaisse $record) {
                        $record->valider(Auth::user());
                        \Filament\Notifications\Notification::make()
                            ->title('Mouvement validé')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListMouvementCaisses::route('/'),
            'create' => Pages\CreateMouvementCaisse::route('/create'),
            'edit' => Pages\EditMouvementCaisse::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('valide', false)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

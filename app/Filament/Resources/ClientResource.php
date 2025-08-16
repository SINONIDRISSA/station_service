<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Models\Client;
use App\Models\Station;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Clients Spéciaux';

    protected static ?string $modelLabel = 'Client';

    protected static ?string $pluralModelLabel = 'Clients';

    protected static ?string $navigationGroup = 'Gestion Commerciale';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('🏢 Informations Client')
                    ->schema([
                        Select::make('type')
                            ->label('Type de client')
                            ->options([
                                'entreprise' => '🏢 Entreprise',
                                'particulier' => '👤 Particulier VIP',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state === 'entreprise') {
                                    $set('nom', null);
                                    $set('prenom', null);
                                } else {
                                    $set('raison_sociale', null);
                                }
                            }),

                        TextInput::make('raison_sociale')
                            ->label('Raison sociale')
                            ->required(fn(callable $get) => $get('type') === 'entreprise')
                            ->visible(fn(callable $get) => $get('type') === 'entreprise')
                            ->maxLength(255),

                        TextInput::make('nom')
                            ->label('Nom')
                            ->required(fn(callable $get) => $get('type') === 'particulier')
                            ->visible(fn(callable $get) => $get('type') === 'particulier')
                            ->maxLength(255),

                        TextInput::make('prenom')
                            ->label('Prénom')
                            ->required(fn(callable $get) => $get('type') === 'particulier')
                            ->visible(fn(callable $get) => $get('type') === 'particulier')
                            ->maxLength(255),

                        Select::make('station_id')
                            ->label('Station')
                            ->relationship('station', 'nom')
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('📞 Contact')
                    ->schema([
                        TextInput::make('telephone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),

                        Textarea::make('adresse')
                            ->label('Adresse')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('💰 Gestion Crédit')
                    ->schema([
                        TextInput::make('credit_limite')
                            ->label('Limite de crédit')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('CFA')
                            ->required()
                            ->default(0),

                        TextInput::make('solde_compte')
                            ->label('Solde actuel')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('CFA')
                            ->disabled()
                            ->default(0)
                            ->helperText('Montant utilisé du crédit'),

                        TextInput::make('numero_contribuable')
                            ->label('Numéro contribuable')
                            ->maxLength(255),

                        Toggle::make('actif')
                            ->label('Client actif')
                            ->default(true)
                            ->helperText('Désactiver pour suspendre les ventes à crédit'),
                    ])
                    ->columns(2),

                Section::make('📝 Observations')
                    ->schema([
                        Textarea::make('observations')
                            ->label('Observations')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Notes particulières sur ce client...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom_complet')
                    ->label('Client')
                    ->sortable(['nom', 'prenom', 'raison_sociale'])
                    ->searchable(['nom', 'prenom', 'raison_sociale'])
                    ->weight('bold')
                    ->color('primary'),

                BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'entreprise',
                        'success' => 'particulier',
                    ])
                    ->formatStateUsing(fn($state) => match($state) {
                        'entreprise' => '🏢 Entreprise',
                        'particulier' => '👤 VIP',
                        default => $state,
                    }),

                TextColumn::make('station.nom')
                    ->label('Station')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('credit_limite')
                    ->label('Limite Crédit')
                    ->money('CFA')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('solde_compte')
                    ->label('Crédit Utilisé')
                    ->money('CFA')
                    ->sortable()
                    ->color(fn($record) =>
                        $record->solde_compte > ($record->credit_limite * 0.8) ? 'danger' :
                        ($record->solde_compte > ($record->credit_limite * 0.5) ? 'warning' : 'success')
                    ),

                TextColumn::make('solde_restant')
                    ->label('Crédit Disponible')
                    ->money('CFA')
                    ->sortable()
                    ->weight('bold')
                    ->color(fn($record) =>
                        $record->solde_restant < ($record->credit_limite * 0.2) ? 'danger' :
                        ($record->solde_restant < ($record->credit_limite * 0.5) ? 'warning' : 'success')
                    ),

                IconColumn::make('actif')
                    ->label('Statut')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'entreprise' => 'Entreprises',
                        'particulier' => 'Particuliers VIP',
                    ]),

                Tables\Filters\SelectFilter::make('station_id')
                    ->relationship('station', 'nom')
                    ->label('Station'),

                Tables\Filters\TernaryFilter::make('actif')
                    ->label('Statut')
                    ->trueLabel('Actifs seulement')
                    ->falseLabel('Inactifs seulement')
                    ->nullable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('credit_operations')
                    ->label('💰 Crédit')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->action(function ($record, array $data) {
                        if ($data['operation'] === 'ajouter') {
                            $record->ajouterCredit($data['montant'], $data['description']);
                        } else {
                            $record->payerCredit($data['montant']);
                        }
                    })
                    ->form([
                        Select::make('operation')
                            ->label('Opération')
                            ->options([
                                'ajouter' => 'Ajouter au crédit utilisé',
                                'payer' => 'Paiement (réduire le crédit)',
                            ])
                            ->required(),

                        TextInput::make('montant')
                            ->label('Montant')
                            ->numeric()
                            ->prefix('CFA')
                            ->required(),

                        TextInput::make('description')
                            ->label('Description')
                            ->placeholder('Ex: Facture #123, Paiement chèque...')
                            ->visible(fn(callable $get) => $get('operation') === 'ajouter'),
                    ]),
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
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}

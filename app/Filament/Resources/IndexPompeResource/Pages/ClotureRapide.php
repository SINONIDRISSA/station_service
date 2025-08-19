<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use App\Models\IndexPompe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Hidden;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Resources\Pages\Page;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ClotureRapide extends Page
{
    use InteractsWithFormActions;

    protected static string $resource = IndexPompeResource::class;

    protected static string $view = 'filament.resources.index-pompe-resource.pages.cloture-rapide';

    protected static ?string $title = 'Clôture Rapide des Services';

    protected static ?string $navigationLabel = 'Clôture Rapide';

    public ?array $data = [];

    public function mount(): void
    {
        // Récupérer tous les services "en_cours" avec relations
        $servicesEnCours = IndexPompe::with(['pompe.cuves.produit', 'pompiste', 'equipe'])
            ->where('statut', 'en_cours')
            ->whereDate('date_service', today())
            ->get();

        // Préparer les données avec l'heure actuelle automatiquement remplie
        $heureActuelle = now()->format('H:i');

        $this->data = $servicesEnCours->mapWithKeys(function ($service) use ($heureActuelle) {
            return [
                $service->id => [
                    'index_fin' => '',
                    'recette_remise' => '',
                    'heure_fin' => $heureActuelle, // Heure actuelle automatique
                    'observations' => '',
                ]
            ];
        })->toArray();
    }

    protected function getFormSchema(): array
    {
        $servicesEnCours = IndexPompe::with(['pompe.cuves.produit', 'pompiste', 'equipe'])
            ->where('statut', 'en_cours')
            ->whereDate('date_service', today())
            ->get();

        $schema = [];

        foreach ($servicesEnCours as $service) {
            // Récupérer le prix du produit via la pompe
            $produit = $service->pompe->cuves()->first()?->produit;
            $prixProduit = $produit ? $produit->prixVente : 650; // Prix par défaut si pas trouvé

            $schema[] = Section::make("⛽ {$service->pompe->nom} - {$service->pompiste->name}")
                ->description("Équipe: {$service->equipe->nom} | Début: {$service->heure_debut} | Index début: " . number_format($service->index_debut, 3) . " L | Produit: " . ($produit->nom ?? 'N/A') . " ({$prixProduit} CFA/L)")
                ->schema([
                    Grid::make(4)
                        ->schema([
                            TextInput::make("data.{$service->id}.index_fin")
                                ->label('Index de fin')
                                ->required()
                                ->numeric()
                                ->step(0.001)
                                ->suffix('L')
                                ->placeholder('Ex: ' . number_format($service->index_debut + 50, 3))
                                ->extraInputAttributes([
                                    'data-index-debut' => $service->index_debut,
                                    'data-prix' => $prixProduit,
                                    'data-service-id' => $service->id,
                                    'onchange' => "calculerAutomatique(this)",
                                ]),

                            TextInput::make("data.{$service->id}.litres_vendus")
                                ->label('Litres vendus')
                                ->disabled()
                                ->suffix('L')
                                ->dehydrated(false)
                                ->extraInputAttributes([
                                    'id' => "litres_vendus_{$service->id}",
                                ]),

                            TextInput::make("data.{$service->id}.recette_theorique")
                                ->label('💰 Recette théorique')
                                ->disabled()
                                ->suffix('CFA')
                                ->dehydrated(false)
                                ->extraInputAttributes([
                                    'id' => "recette_theorique_{$service->id}",
                                ]),

                            TimePicker::make("data.{$service->id}.heure_fin")
                                ->label('⏰ Heure de fin')
                                ->seconds(false)
                                ->default(now()->format('H:i')),
                        ]),

                    Grid::make(2)
                        ->schema([
                            TextInput::make("data.{$service->id}.recette_remise")
                                ->label('💰 Argent compté/remis')
                                ->required()
                                ->numeric()
                                ->suffix('CFA')
                                ->placeholder('Montant en CFA')
                                ->extraInputAttributes([
                                    'data-service-id' => $service->id,
                                    'onchange' => "calculerEcart(this)",
                                ]),

                            TextInput::make("data.{$service->id}.ecart_recette")
                                ->label('Écart')
                                ->disabled()
                                ->suffix('CFA')
                                ->dehydrated(false)
                                ->helperText('Positif = manque, Négatif = surplus')
                                ->extraInputAttributes([
                                    'id' => "ecart_recette_{$service->id}",
                                ]),
                        ]),

                    Textarea::make("data.{$service->id}.observations")
                        ->label('Observations')
                        ->placeholder('Remarques, incidents, anomalies...')
                        ->rows(2),
                ])
                ->collapsible();
        }

        if (empty($schema)) {
            $schema[] = Section::make('ℹ️ Aucun service en cours')
                ->description('Tous les services du jour ont été clôturés ou aucun service n\'est actuellement actif.')
                ->schema([]);
        }

        return $schema;
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('cloturerTous')
                ->label('🔒 Clôturer tous les services')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Confirmer la clôture')
                ->modalDescription('Êtes-vous sûr de vouloir clôturer tous les services ? Cette action ne peut pas être annulée.')
                ->extraAttributes([
                    'onclick' => 'mettreAJourHeuresActuelles()'
                ])
                ->action('cloturerServices'),

            Actions\Action::make('annuler')
                ->label('Annuler')
                ->color('gray')
                ->url(IndexPompeResource::getUrl('index')),
        ];
    }

    public function cloturerServices(): void
    {
        $data = $this->form->getState();
        $servicesTraites = 0;
        $servicesEnRevision = 0;

        foreach ($data as $serviceId => $serviceData) {
            $service = IndexPompe::find($serviceId);

            if ($service && isset($serviceData['index_fin']) && isset($serviceData['recette_remise'])) {
                // Récupérer le prix du produit pour ce service
                $produit = $service->pompe->cuves()->first()?->produit;
                $prixProduit = $produit ? $produit->prixVente : 650;

                // Calculs précis avec le bon prix
                $indexFin = (float) $serviceData['index_fin'];
                $recetteRemise = (float) $serviceData['recette_remise'];
                $litresVendus = round($indexFin - $service->index_debut, 3);
                $recetteTheorique = round($litresVendus * $prixProduit);
                $ecartRecette = $recetteTheorique - $recetteRemise;

                $service->update([
                    'index_fin' => $indexFin,
                    'heure_fin' => $serviceData['heure_fin'],
                    'litres_vendus' => $litresVendus,
                    'recette_theorique' => $recetteTheorique,
                    'recette_remise' => $recetteRemise,
                    'ecart_recette' => $ecartRecette,
                    'observations' => $serviceData['observations'] ?? null,
                    'statut' => 'termine',

                    // Nouveaux champs de validation automatique
                    'heure_validation' => now(),
                    'validateur_id' => Auth::id(),
                    'prix_unitaire_reel' => $prixProduit,
                    'controle_effectue' => true,
                    'ecart_autorise' => 50.00, // Écart autorisé par défaut
                    'ecart_valide' => abs($ecartRecette) <= 50.00,
                    'statut_validation' => abs($ecartRecette) <= 50.00 ? 'valide' : 'en_revision',
                ]);

                // Si l'écart est dans les tolérances, clôturer définitivement
                if (abs($ecartRecette) <= 50.00) {
                    $service->update([
                        'date_cloture_definitive' => now()
                    ]);
                } else {
                    // Si écart important, ajouter une justification automatique
                    $service->update([
                        'justification_ecart' => "Écart de " . number_format($ecartRecette, 0, ',', ' ') . " FCFA détecté - Nécessite révision",
                        'anomalies_detectees' => "Écart supérieur à la tolérance autorisée de 50 FCFA"
                    ]);
                    $servicesEnRevision++;
                }

                $servicesTraites++;
            }
        }

        // Notification différenciée selon les résultats
        if ($servicesEnRevision > 0) {
            Notification::make()
                ->title('Clôture terminée avec alertes')
                ->body("{$servicesTraites} services clôturés. {$servicesEnRevision} service(s) nécessitent une révision pour écart important.")
                ->warning()
                ->send();
        } else {
            Notification::make()
                ->title('Clôture terminée')
                ->body("{$servicesTraites} services ont été clôturés avec succès. Tous les écarts sont dans les tolérances.")
                ->success()
                ->send();
        }

        $this->redirect(IndexPompeResource::getUrl('index'));
    }
}

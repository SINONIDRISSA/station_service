<?php

namespace App\Filament\Resources\ProduitResource\Pages;

use App\Filament\Resources\ProduitResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProduit extends CreateRecord
{
    protected static string $resource = ProduitResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Si prixUnitaire n'est pas fourni, utiliser prixVente

        if (empty($data['prixUnitaire']) && !empty($data['prixVente'])) {
            $data['prixUnitaire'] = $data['prixVente'];
        }

        // Ajouter stockActuel par défaut s'il n'existe pas
        if (!isset($data['stockActuel'])) {
            $data['stockActuel'] = 0;
        }

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Produit créé avec succès';
    }
}

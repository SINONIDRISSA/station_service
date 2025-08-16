<?php

namespace App\Filament\Resources\VenteResource\Pages;

use App\Filament\Resources\VenteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVente extends CreateRecord
{
    protected static string $resource = VenteResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Générer automatiquement le numéro de vente
        if (empty($data['numero_vente'])) {
            $vente = new (static::getModel());
            $data['numero_vente'] = $vente->genererNumeroVente();
        }

        // Calculer le montant total
        if (isset($data['quantite']) && isset($data['prix_unitaire'])) {
            $data['montant_total'] = $data['quantite'] * $data['prix_unitaire'];
        }

        return $data;
    }
}

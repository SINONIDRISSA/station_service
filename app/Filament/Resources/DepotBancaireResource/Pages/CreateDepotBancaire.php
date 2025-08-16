<?php

namespace App\Filament\Resources\DepotBancaireResource\Pages;

use App\Filament\Resources\DepotBancaireResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDepotBancaire extends CreateRecord
{
    protected static string $resource = DepotBancaireResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Auto-calculer la recette si les dates de période sont définies
        if (!empty($data['periode_debut']) && !empty($data['periode_fin'])) {
            $record = new \App\Models\DepotBancaire($data);
            $recette = $record->calculerRecettePeriode();
            $data['recette_calculee'] = $recette;
        }

        return $data;
    }
}

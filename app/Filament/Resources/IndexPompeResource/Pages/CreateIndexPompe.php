<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIndexPompe extends CreateRecord
{
    protected static string $resource = IndexPompeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calculer les litres vendus si index_fin est fourni
        if (isset($data['index_fin']) && isset($data['index_debut'])) {
            $data['litres_vendus'] = $data['index_fin'] - $data['index_debut'];
        }

        return $data;
    }
}

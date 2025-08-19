<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use Illuminate\Support\Facades\DB;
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
        // Validation rapide des données
        $data['index_debut'] = (float) ($data['index_debut'] ?? 0);
        $data['index_fin'] = (float) ($data['index_fin'] ?? 0);
        $data['litres_vendus'] = $data['index_fin'] > $data['index_debut']
            ? $data['index_fin'] - $data['index_debut']
            : 0;

        // Optimisation transactionnelle
            DB::beginTransaction();
        try {
            // Ici, tu pourrais ajouter d'autres traitements ou validations
                DB::commit();
        } catch (\Exception $e) {
                DB::rollBack();
            throw $e;
        }

        return $data;
    }
}

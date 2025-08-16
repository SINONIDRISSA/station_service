<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIndexPompe extends EditRecord
{
    protected static string $resource = IndexPompeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Recalculer les litres vendus si les index changent
        if (isset($data['index_fin']) && isset($data['index_debut'])) {
            $data['litres_vendus'] = $data['index_fin'] - $data['index_debut'];
        }

        return $data;
    }
}

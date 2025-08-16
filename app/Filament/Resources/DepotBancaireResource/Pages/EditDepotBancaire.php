<?php

namespace App\Filament\Resources\DepotBancaireResource\Pages;

use App\Filament\Resources\DepotBancaireResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDepotBancaire extends EditRecord
{
    protected static string $resource = DepotBancaireResource::class;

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
        // Recalculer la recette si les dates de période ont changé
        if (!empty($data['periode_debut']) && !empty($data['periode_fin'])) {
            $record = new \App\Models\DepotBancaire($data);
            $recette = $record->calculerRecettePeriode();
            $data['recette_calculee'] = $recette;
        }

        return $data;
    }
}

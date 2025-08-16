<?php

namespace App\Filament\Resources\DepotBancaireResource\Pages;

use App\Filament\Resources\DepotBancaireResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDepotBancaire extends ViewRecord
{
    protected static string $resource = DepotBancaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

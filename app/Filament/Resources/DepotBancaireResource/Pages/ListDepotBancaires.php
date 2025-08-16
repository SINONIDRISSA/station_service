<?php

namespace App\Filament\Resources\DepotBancaireResource\Pages;

use App\Filament\Resources\DepotBancaireResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDepotBancaires extends ListRecords
{
    protected static string $resource = DepotBancaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

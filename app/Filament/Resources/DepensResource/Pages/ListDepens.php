<?php

namespace App\Filament\Resources\DepensResource\Pages;

use App\Filament\Resources\DepensResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDepens extends ListRecords
{
    protected static string $resource = DepensResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

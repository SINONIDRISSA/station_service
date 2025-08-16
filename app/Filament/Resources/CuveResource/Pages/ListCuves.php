<?php

namespace App\Filament\Resources\CuveResource\Pages;

use App\Filament\Resources\CuveResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCuves extends ListRecords
{
    protected static string $resource = CuveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

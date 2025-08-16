<?php

namespace App\Filament\Resources\TransfertFondResource\Pages;

use App\Filament\Resources\TransfertFondResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransfertFonds extends ListRecords
{
    protected static string $resource = TransfertFondResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

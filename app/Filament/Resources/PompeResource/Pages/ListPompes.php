<?php

namespace App\Filament\Resources\PompeResource\Pages;

use App\Filament\Resources\PompeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPompes extends ListRecords
{
    protected static string $resource = PompeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

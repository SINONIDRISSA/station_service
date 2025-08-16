<?php

namespace App\Filament\Resources\PompisteResource\Pages;

use App\Filament\Resources\PompisteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPompistes extends ListRecords
{
    protected static string $resource = PompisteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Nouveau Pompiste'),
        ];
    }
}

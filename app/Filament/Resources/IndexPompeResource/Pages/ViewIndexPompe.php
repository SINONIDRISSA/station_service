<?php

namespace App\Filament\Resources\IndexPompeResource\Pages;

use App\Filament\Resources\IndexPompeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewIndexPompe extends ViewRecord
{
    protected static string $resource = IndexPompeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

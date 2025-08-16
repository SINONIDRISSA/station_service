<?php

namespace App\Filament\Resources\DepenseResource\Pages;

use App\Filament\Resources\DepenseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDepense extends ViewRecord
{
    protected static string $resource = DepenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

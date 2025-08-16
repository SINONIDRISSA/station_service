<?php

namespace App\Filament\Resources\PompisteResource\Pages;

use App\Filament\Resources\PompisteResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPompiste extends ViewRecord
{
    protected static string $resource = PompisteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

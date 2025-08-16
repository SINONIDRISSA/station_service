<?php

namespace App\Filament\Resources\PompisteResource\Pages;

use App\Filament\Resources\PompisteResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePompiste extends CreateRecord
{
    protected static string $resource = PompisteResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\PompisteResource\Pages;

use App\Filament\Resources\PompisteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPompiste extends EditRecord
{
    protected static string $resource = PompisteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\PompeResource\Pages;

use App\Filament\Resources\PompeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPompe extends EditRecord
{
    protected static string $resource = PompeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

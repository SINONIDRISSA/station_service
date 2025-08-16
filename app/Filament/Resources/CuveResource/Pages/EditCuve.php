<?php

namespace App\Filament\Resources\CuveResource\Pages;

use App\Filament\Resources\CuveResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCuve extends EditRecord
{
    protected static string $resource = CuveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

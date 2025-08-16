<?php

namespace App\Filament\Resources\TransfertFondResource\Pages;

use App\Filament\Resources\TransfertFondResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransfertFond extends EditRecord
{
    protected static string $resource = TransfertFondResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

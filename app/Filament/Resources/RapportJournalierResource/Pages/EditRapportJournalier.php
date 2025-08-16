<?php

namespace App\Filament\Resources\RapportJournalierResource\Pages;

use App\Filament\Resources\RapportJournalierResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRapportJournalier extends EditRecord
{
    protected static string $resource = RapportJournalierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

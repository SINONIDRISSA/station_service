<?php

namespace App\Filament\Resources\RapportJournalierResource\Pages;

use App\Filament\Resources\RapportJournalierResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRapportJournaliers extends ListRecords
{
    protected static string $resource = RapportJournalierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

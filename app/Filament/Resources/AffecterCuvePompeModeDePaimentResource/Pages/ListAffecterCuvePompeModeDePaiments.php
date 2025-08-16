<?php

namespace App\Filament\Resources\AffecterCuvePompeModeDePaimentResource\Pages;

use App\Filament\Resources\AffecterCuvePompeModeDePaimentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAffecterCuvePompeModeDePaiments extends ListRecords
{
    protected static string $resource = AffecterCuvePompeModeDePaimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\AffecterCuvePompeModeDePaimentResource\Pages;

use App\Filament\Resources\AffecterCuvePompeModeDePaimentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAffecterCuvePompeModeDePaiment extends EditRecord
{
    protected static string $resource = AffecterCuvePompeModeDePaimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\YesResource\Pages\CaisseResource;

use App\Filament\Resources\YesResource;
use Filament\Resources\Pages\Page;

class ViewCaisse extends Page
{
    protected static string $resource = YesResource::class;

    protected static string $view = 'filament.resources.yes-resource.pages.caisse-resource.view-caisse';
}

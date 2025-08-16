<?php

namespace App\Filament\Resources\FournisseurLivraisonProduitReglementResource\Pages;

use App\Filament\Resources\FournisseurLivraisonProduitReglementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditFournisseurLivraisonProduitReglement extends EditRecord
{
    protected static string $resource = FournisseurLivraisonProduitReglementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Commande modifiée')
            ->body('Les informations de la commande ont été mises à jour.');
    }

    public function getTitle(): string
    {
        return 'Modifier la commande';
    }
}

<?php

namespace App\Filament\Resources\FournisseurLivraisonProduitReglementResource\Pages;

use App\Filament\Resources\FournisseurLivraisonProduitReglementResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateFournisseurLivraisonProduitReglement extends CreateRecord
{
    protected static string $resource = FournisseurLivraisonProduitReglementResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Commande créée')
            ->body('La commande a été enregistrée avec succès.');
    }

    public function getTitle(): string
    {
        return 'Nouvelle commande';
    }
}

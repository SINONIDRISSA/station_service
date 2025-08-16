<?php

namespace App\Filament\Resources\FournisseurLivraisonProduitReglementResource\Pages;

use App\Filament\Resources\FournisseurLivraisonProduitReglementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFournisseurLivraisonProduitReglements extends ListRecords
{
    protected static string $resource = FournisseurLivraisonProduitReglementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Nouvelle commande')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTitle(): string
    {
        return 'Commandes & Livraisons';
    }
}

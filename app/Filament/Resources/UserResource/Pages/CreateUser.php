<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Mutate the form data before creating the record.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ajouter automatiquement l'ID de l'utilisateur connecté comme créateur
        $authUser = Auth::user();
        $data['user_creator_id'] = $authUser ? $authUser->id : '1';

        return $data;
    }
}

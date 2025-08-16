<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

/**
 * Widget de désactivation du polling automatique Livewire
 * Corrige le problème de rechargement toutes les 3-5 secondes
 */
class NoPollWidget extends Widget
{
    protected static string $view = 'filament.widgets.no-poll';
    protected static ?int $sort = -1;
    protected static bool $isLazy = false;

    // Désactiver complètement le polling
    protected $pollingInterval = null;

    public function getPollingInterval(): ?string
    {
        return null;
    }

    protected function getViewData(): array
    {
        return [
            'message' => '🔧 Polling automatique désactivé pour optimiser les performances'
        ];
    }
}

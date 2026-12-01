<?php

namespace App\Filament\Resources\Oficios\Pages;

use App\Filament\Resources\Oficios\OficioResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class CreateOficio extends CreateRecord
{
    protected static string $resource = OficioResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->color('gray')
            ->action(function () {
                Notification::make()
                    ->title('Edición cancelada')
                    ->body('Los cambios no se guardaron.')
                    ->send();

                return $this->redirect($this->getResource()::getUrl('index'), navigate: true);
            });
    }
}

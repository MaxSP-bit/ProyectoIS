<?php

namespace App\Filament\Resources\Oficios\Pages;

use App\Filament\Resources\Oficios\OficioResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class EditOficio extends EditRecord
{
    protected static string $resource = OficioResource::class;

    protected function getRedirectUrl():string
    {
        return $this ->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Oficio actualizado';
    }

    protected function getDeletedNotificationTitle(): ?string
    {
        return 'Oficio eliminado';
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->color('gray')
            ->action(function () {
                Notification::make()
                    ->title('Acción cancelada')
                    ->body('No se guardaron los datos del oficio.')
                    ->send();

                return $this->redirect($this->getResource()::getUrl('index'), navigate: true);
            });
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make() 
        ];
    }
}

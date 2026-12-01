<?php

namespace App\Filament\Resources\Usuarios\Pages;

use App\Filament\Resources\Usuarios\UsuarioResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class EditUsuario extends EditRecord
{
    protected static string $resource = UsuarioResource::class;

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->color('gray')
            ->action(function () {
                Notification::make()
                    ->title('Acción cancelada')
                    ->body('No se guardaron los datos del usuario.')
                    ->send();

                return $this->redirect($this->getResource()::getUrl('index'), navigate: true);
            });
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Usuario actualizado';
    }

    protected function getDeletedNotificationTitle(): ?string
    {
        return 'Usuario eliminado';
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->successNotificationTitle('Usuario eliminado'),
        ];
    }
}

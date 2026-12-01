<?php

namespace App\Filament\Resources\Documentos\Pages;

use App\Filament\Resources\Documentos\DocumentoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class EditDocumento extends EditRecord
{
    protected static string $resource = DocumentoResource::class;

    protected function getRedirectUrl():string
    {
        return $this ->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Documento actualizado';
    }

    protected function getDeletedNotificationTitle(): ?string
    {
        return 'Documento eliminado';
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->color('gray')
            ->action(function () {
                Notification::make()
                    ->title('Acción cancelada')
                    ->body('No se guardaron los datos del documento.')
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

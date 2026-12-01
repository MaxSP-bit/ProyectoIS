<?php

namespace App\Filament\Resources\Documentos\Pages;

use App\Filament\Resources\Documentos\DocumentoResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EditDocumento extends EditRecord
{
    protected static string $resource = DocumentoResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Documento actualizado';
    }

    protected function getDeletedNotificationTitle(): ?string
    {
        return 'Documento eliminado';
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $documento = $record->newQuery()
                ->with('estado')
                ->lockForUpdate()
                ->findOrFail($record->getKey());
            $estadoAnteriorId = (int) $documento->esdo_id_estado_documento;
            $estadoNuevoId = array_key_exists('esdo_id_estado_documento', $data)
                ? (int) $data['esdo_id_estado_documento']
                : $estadoAnteriorId;

            if ($estadoNuevoId !== $estadoAnteriorId) {
                Gate::authorize('cambiarEstadoDirectamente', [$documento, $estadoNuevoId]);
            }

            $documento->fill($data);
            $documento->save();

            return $documento;
        });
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

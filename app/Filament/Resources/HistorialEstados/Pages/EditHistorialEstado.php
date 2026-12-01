<?php

namespace App\Filament\Resources\HistorialEstados\Pages;

use App\Filament\Resources\HistorialEstados\HistorialEstadoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHistorialEstado extends EditRecord
{
    protected static string $resource = HistorialEstadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

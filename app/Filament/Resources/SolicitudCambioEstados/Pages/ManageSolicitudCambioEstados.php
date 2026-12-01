<?php

namespace App\Filament\Resources\SolicitudCambioEstados\Pages;

use App\Filament\Resources\SolicitudCambioEstados\SolicitudCambioEstadoResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSolicitudCambioEstados extends ManageRecords
{
    protected static string $resource = SolicitudCambioEstadoResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

<?php

namespace App\Filament\Resources\HistorialEstados\Pages;

use App\Filament\Resources\HistorialEstados\HistorialEstadoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHistorialEstados extends ListRecords
{
    protected static string $resource = HistorialEstadoResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

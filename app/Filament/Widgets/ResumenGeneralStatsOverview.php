<?php

namespace App\Filament\Widgets;

use App\Models\Documento;
use App\Models\TipoRevision;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ResumenGeneralStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = [
            Stat::make('Documentos registrados', Documento::count())
                ->description('Total de documentos en el sistema')
                ->icon('heroicon-o-document-text'),
        ];

        $tiposRevision = TipoRevision::withCount('oficios')->get();

        foreach ($tiposRevision as $tipo) {
            $nombreTipo = $tipo->tire_tipo_revision ?? 'Sin nombre';

            $stats[] = Stat::make("Oficios: {$nombreTipo}", $tipo->oficios_count)
                ->description('Oficios con este tipo de revisión')
                ->icon('heroicon-o-clipboard-document-check');
        }

        return $stats;
    }
}
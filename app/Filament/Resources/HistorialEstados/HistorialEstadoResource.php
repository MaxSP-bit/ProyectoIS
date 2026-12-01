<?php

namespace App\Filament\Resources\HistorialEstados;

use App\Filament\Resources\Documentos\DocumentoResource;
use App\Filament\Resources\HistorialEstados\Pages\ListHistorialEstados;
use App\Models\HistorialEstado;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HistorialEstadoResource extends Resource
{
    protected static ?string $model = HistorialEstado::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $modelLabel = 'cambio de estado';

    protected static ?string $pluralModelLabel = 'Historial de cambios';

    protected static ?string $navigationLabel = 'Historial de cambios';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('documento.docu_folio')
                    ->label('Folio')
                    ->searchable()
                    ->sortable()
                    ->url(fn (HistorialEstado $record) => $record->documento
                        ? DocumentoResource::getUrl('edit', ['record' => $record->documento])
                        : null),
                TextColumn::make('anterior.esdo_estado_documento')
                    ->label('Estado anterior')
                    ->placeholder('—'),
                TextColumn::make('nuevo.esdo_estado_documento')
                    ->label('Estado nuevo'),
                TextColumn::make('empleado.empl_nombre_pila')
                    ->label('Responsable')
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHistorialEstados::route('/'),
        ];
    }
}
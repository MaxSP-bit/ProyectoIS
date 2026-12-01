<?php

namespace App\Filament\Resources\Documentos\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HistorialRelationManager extends RelationManager
{
    protected static string $relationship = 'historial';

    protected static ?string $title = 'Historial de estados';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('anterior.esdo_estado_documento')->label('Estado anterior')->placeholder('—'),
                TextColumn::make('nuevo.esdo_estado_documento')->label('Estado nuevo'),
                TextColumn::make('empleado.empl_nombre_pila')->label('Responsable'),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([])
            ->recordActions([]);
    }
}
<?php

namespace App\Filament\Resources\Usuarios\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UsuariosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable(),

                TextColumn::make('puesto.pues_nombre')
                    ->label('Puesto')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('empleado_vinculado')
                    ->label('Empleado Vinculado')
                    ->getStateUsing(function ($record): string {
                        if (! $record->empleado) {
                            return 'Sin asignar';
                        }

                        return collect([
                            $record->empleado->empl_nombre_pila,
                            $record->empleado->empl_apaterno,
                            $record->empleado->empl_amaterno,
                        ])->filter()->implode(' ');
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('empleado', function (Builder $empleadoQuery) use ($search): void {
                            $empleadoQuery->where('empl_nombre_pila', 'like', "%{$search}%")
                                ->orWhere('empl_apaterno', 'like', "%{$search}%")
                                ->orWhere('empl_amaterno', 'like', "%{$search}%");
                        });
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()    
                    ->successNotificationTitle('Usuario eliminado'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
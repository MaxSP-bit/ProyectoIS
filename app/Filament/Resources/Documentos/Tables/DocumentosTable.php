<?php

namespace App\Filament\Resources\Documentos\Tables;

use App\Models\Documento;
use App\Models\SolicitudCambioEstado;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;


class DocumentosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('docu_folio')
                    ->label('Folio')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('docu_descripcion')
                    ->label('Descripción')
                    ->limit(50)
                    ->wrap()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('contribuyente.cont_rfc')
                    ->label('Contribuyente')
                    ->searchable(),

                TextColumn::make('tipo.tido_tipo_documento')
                    ->label('Tipo'),

                TextColumn::make('estado.esdo_estado_documento')
                    ->label('Estado')
                    ->searchable(),

                TextColumn::make('docu_fecha_creacion')
                    ->label('Fecha de creación')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->emptyStateHeading('Sin resultados')

            ->filters([
                SelectFilter::make('tido_id_tipo_documento')
                    ->label('Tipo')
                    ->options([
                        1 => 'Factura',
                        2 => 'Estado de cuenta',
                        3 => 'Declaracion',
                    ]),
                SelectFilter::make('esdo_id_estado_documento')
                    ->label('Estado')
                    ->options([
                        1 => 'En revisión',
                        2 => 'Cancelado',
                        3 => 'Entregado',
                    ]),
                Filter::make('fecha')
                    ->label('Fecha de creación')
                    ->schema([
                        DatePicker::make('desde'),
                        DatePicker::make('hasta'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['desde'], fn ($q, $d) => $q->whereDate('docu_fecha_creacion', '>=', $d))
                        ->when($data['hasta'], fn ($q, $d) => $q->whereDate('docu_fecha_creacion', '<=', $d))
                    ),
            ])

            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make()    
                 ->successNotificationTitle('Documento eliminado'),
                Action::make('solicitarCambioEstado')
                    ->label('Solicitar cambio de estado')
                    ->schema([
                        Select::make('estado_solicitado')
                            ->label('Estado solicitado')
                            ->options([
                                'Cancelado' => 'Cancelado',
                                'Entregado' => 'Entregado',
                            ])
                            ->required(),
                    ])
                    ->visible(fn (Documento $record): bool => auth()->user()?->esPuesto('Supervisor') === true
                        && $record->estado?->esdo_estado_documento === 'En revisión')
                    ->action(function (Documento $record, array $data): void {
                        $usuario = auth()->user();

                        if (! $usuario instanceof User) {
                            abort(403);
                        }

                        SolicitudCambioEstado::solicitarCambio(
                            $record,
                            $usuario,
                            $data['estado_solicitado'],
                        );

                        Notification::make()
                            ->title('Solicitud de cambio enviada.')
                            ->success()
                            ->send();
                    }),
                Action::make('abrir')
                    ->label('Abrir archivo')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Documento $record) => asset('storage/'.$record->docu_archivo))
                    ->openUrlInNewTab()
                    ->visible(fn (Documento $record) => filled($record->docu_archivo)),
            ])

            ->recordAction(null)
            ->recordUrl(null)
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}

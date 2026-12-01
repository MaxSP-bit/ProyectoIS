<?php

namespace App\Filament\Resources\SolicitudCambioEstados;

use App\Filament\Resources\SolicitudCambioEstados\Pages\ManageSolicitudCambioEstados;
use App\Models\SolicitudCambioEstado;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SolicitudCambioEstadoResource extends Resource
{
    protected static ?string $model = SolicitudCambioEstado::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Solicitudes de cambio';

    protected static ?string $modelLabel = 'solicitud de cambio';

    protected static ?string $pluralModelLabel = 'solicitudes de cambio';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('estado_solicitud', SolicitudCambioEstado::ESTADO_PENDIENTE);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('documento.docu_folio')
                    ->label('Folio')
                    ->searchable(),
                TextColumn::make('solicitante_nombre')
                    ->label('Solicitante'),
                TextColumn::make('estadoSolicitado.esdo_estado_documento')
                    ->label('Estado solicitado'),
                TextColumn::make('created_at')
                    ->label('Fecha de solicitud')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                Action::make('aprobar')
                    ->label('Aprobar')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (): bool => auth()->user()?->esPuesto('Coordinador', 'Jefe de Área') === true)
                    ->action(function (SolicitudCambioEstado $record): void {
                        self::resolver($record, true);
                    }),
                Action::make('rechazar')
                    ->label('Rechazar')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (): bool => auth()->user()?->esPuesto('Coordinador', 'Jefe de Área') === true)
                    ->action(function (SolicitudCambioEstado $record): void {
                        self::resolver($record, false);
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSolicitudCambioEstados::route('/'),
        ];
    }

    private static function resolver(SolicitudCambioEstado $record, bool $aprobar): void
    {
        $usuario = auth()->user();

        if (! $usuario instanceof User) {
            abort(403);
        }

        $record->resolver($usuario, $aprobar);

        Notification::make()
            ->title($aprobar ? 'Solicitud aprobada.' : 'Solicitud rechazada.')
            ->success()
            ->send();
    }
}

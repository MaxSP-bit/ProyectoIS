<?php

namespace App\Models;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SolicitudCambioEstado extends Model
{
    public const ESTADO_PENDIENTE = 'pendiente';

    public const ESTADO_APROBADA = 'aprobada';

    public const ESTADO_RECHAZADA = 'rechazada';

    protected $fillable = [
        'docu_id_documento',
        'esdo_estado_solicitado_id',
        'solicitante_id',
        'solicitante_nombre',
        'estado_solicitud',
        'resuelta_por_id',
        'resuelta_por_nombre',
        'resuelta_at',
    ];

    protected function casts(): array
    {
        return [
            'resuelta_at' => 'datetime',
        ];
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class, 'docu_id_documento', 'docu_id_documento');
    }

    public function estadoSolicitado(): BelongsTo
    {
        return $this->belongsTo(EstadoDocumento::class, 'esdo_estado_solicitado_id', 'esdo_id_estado_documento');
    }

    public static function solicitarCambio(Documento $documento, User $solicitante, string $estado): self
    {
        return DB::transaction(function () use ($documento, $solicitante, $estado): self {
            $documento = Documento::query()
                ->with('estado')
                ->lockForUpdate()
                ->findOrFail($documento->getKey());

            Gate::forUser($solicitante)->authorize('solicitarCambioEstado', [$documento, $estado]);

            if ($documento->solicitudesCambioEstado()
                ->where('estado_solicitud', self::ESTADO_PENDIENTE)
                ->exists()) {
                throw ValidationException::withMessages([
                    'estado_solicitado' => 'Ya existe una solicitud pendiente para este documento.',
                ]);
            }

            $estadoSolicitado = EstadoDocumento::query()
                ->where('esdo_estado_documento', $estado)
                ->firstOrFail();

            $solicitud = static::query()->create([
                'docu_id_documento' => $documento->getKey(),
                'esdo_estado_solicitado_id' => $estadoSolicitado->getKey(),
                'solicitante_id' => $solicitante->getKey(),
                'solicitante_nombre' => $solicitante->name,
                'estado_solicitud' => self::ESTADO_PENDIENTE,
            ]);

            $destinatarios = User::query()
                ->whereHas('puesto', fn ($query) => $query->whereIn('pues_nombre', ['Coordinador', 'Jefe de Área']))
                ->get();

            if ($destinatarios->isEmpty()) {
                throw ValidationException::withMessages([
                    'estado_solicitado' => 'No hay Coordinadores ni Jefes de área disponibles para recibir la solicitud.',
                ]);
            }

            foreach ($destinatarios as $destinatario) {
                FilamentNotification::make()
                    ->title('Nueva solicitud de cambio de estado')
                    ->body("{$solicitante->name} solicita cambiar el documento {$documento->docu_folio} a {$estado}.")
                    ->sendToDatabase($destinatario);
            }

            return $solicitud;
        });
    }

    public function resolver(User $responsable, bool $aprobar): void
    {
        DB::transaction(function () use ($responsable, $aprobar): void {
            $solicitud = static::query()
                ->lockForUpdate()
                ->findOrFail($this->getKey());
            $documento = Documento::query()
                ->with('estado')
                ->lockForUpdate()
                ->findOrFail($solicitud->docu_id_documento);

            Gate::forUser($responsable)->authorize('aprobarCambioEstado', $documento);

            if ($solicitud->estado_solicitud !== self::ESTADO_PENDIENTE) {
                throw ValidationException::withMessages([
                    'solicitud' => 'La solicitud ya fue resuelta.',
                ]);
            }

            if ($aprobar) {
                $estadoSolicitado = $solicitud->estadoSolicitado;

                if (! in_array($estadoSolicitado?->esdo_estado_documento, ['Cancelado', 'Entregado'], true)
                    || $documento->estado?->esdo_estado_documento !== 'En revisión') {
                    throw ValidationException::withMessages([
                        'solicitud' => 'El documento ya no permite este cambio de estado.',
                    ]);
                }

                $documento->update([
                    'esdo_id_estado_documento' => $estadoSolicitado->getKey(),
                ]);
            }

            $solicitud->update([
                'estado_solicitud' => $aprobar ? self::ESTADO_APROBADA : self::ESTADO_RECHAZADA,
                'resuelta_por_id' => $responsable->getKey(),
                'resuelta_por_nombre' => $responsable->name,
                'resuelta_at' => now(),
            ]);
        });
    }
}

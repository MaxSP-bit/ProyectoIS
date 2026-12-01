<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Documento extends Model
{
    protected $table = 'documento_';

    protected $primaryKey = 'docu_id_documento';

    public $timestamps = false;

    protected $fillable = [
        'docu_folio',
        'docu_descripcion',
        'docu_fecha_creacion',
        'tido_id_tipo_documento',
        'esdo_id_estado_documento',
        'cont_id_contribuyente',
        'ofic_id_oficio',
        'docu_archivo',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'tido_id_tipo_documento', 'tido_id_tipo_documento');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoDocumento::class, 'esdo_id_estado_documento', 'esdo_id_estado_documento');
    }

    public function contribuyente(): BelongsTo
    {
        return $this->belongsTo(Contribuyente::class, 'cont_id_contribuyente', 'cont_id_contribuyente');
    }

    public function oficio(): BelongsTo
    {
        return $this->belongsTo(Oficio::class, 'ofic_id_oficio', 'ofic_id_oficio');
    }

    public function historial()
    {
        return $this->hasMany(HistorialEstado::class, 'docu_id_documento', 'docu_id_documento');
    }

    protected static function booted(): void
    {
        static::creating(function (Documento $documento) {
            $documento->esdo_id_estado_documento ??= EstadoDocumento::where('esdo_estado_documento', 'En revisión')
                ->value('esdo_id_estado_documento');
        });

        static::created(function (Documento $documento) {
            $documento->historial()->create([
                'esdo_id_estado_anterior' => null,
                'esdo_id_estado_nuevo' => $documento->esdo_id_estado_documento,
                'empleado_id' => auth()->user()?->empleado_id,
            ]);
        });

        static::updated(function (Documento $documento) {
            if ($documento->wasChanged('esdo_id_estado_documento')) {
                $documento->historial()->create([
                    'esdo_id_estado_anterior' => $documento->getOriginal('esdo_id_estado_documento'),
                    'esdo_id_estado_nuevo' => $documento->esdo_id_estado_documento,
                    'empleado_id' => auth()->user()?->empleado_id,
                ]);
            }
        });
    }

    public function solicitudesCambioEstado(): HasMany
    {
        return $this->hasMany(SolicitudCambioEstado::class, 'docu_id_documento', 'docu_id_documento');
    }
}

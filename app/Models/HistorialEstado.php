<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialEstado extends Model
{
    protected $table = 'historial_estados';
    protected $primaryKey = 'hies_id';

    protected $fillable = [
        'docu_id_documento',
        'esdo_id_estado_anterior',
        'esdo_id_estado_nuevo',
        'empleado_id',
    ];

    public function anterior() { return $this->belongsTo(EstadoDocumento::class, 'esdo_id_estado_anterior', 'esdo_id_estado_documento'); }
    public function nuevo()    { return $this->belongsTo(EstadoDocumento::class, 'esdo_id_estado_nuevo', 'esdo_id_estado_documento'); }
    public function empleado() { return $this->belongsTo(Empleado::class, 'empleado_id'); }
    public function documento() { return $this->belongsTo(Documento::class, 'docu_id_documento', 'docu_id_documento'); }
}
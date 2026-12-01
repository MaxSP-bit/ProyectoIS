<?php

namespace App\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class Contribuyente extends Model
{
    protected $table = 'contribuyente_';

    protected $primaryKey = 'cont_id_contribuyente';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellidoPaterno',
        'apellidoMaterno',
        'cont_razon_social',
        'cont_rfc',
    ];

    protected static function booted(): void
    {
        static::updating(function (Contribuyente $contribuyente) {
            if ($contribuyente->isDirty('cont_rfc')) {
                $contribuyente->cont_rfc = $contribuyente->getOriginal('cont_rfc');

                Notification::make()
                    ->title('RFC no modificable')
                    ->body('El RFC no se puede modificar una vez registrado.')
                    ->danger()
                    ->send();

                throw new LogicException('El RFC no se puede modificar.');
            }
        });
    }
}
<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\EstadoDocumento;
use App\Models\User;

class DocumentoPolicy
{
    private const ESTADOS_CON_APROBACION = ['Cancelado', 'Entregado'];

    private const PUESTO_CONSULTA = [
        'Auditor', 'Supervisor', 'Coordinador', 'Jefe de Área',
        'auditor', 'supervisor', 'coordinador', 'jefe_area', 'jefe de área',
    ];

    private const PUESTO_GESTION = [
        'Supervisor', 'Coordinador', 'Jefe de Área',
        'supervisor', 'coordinador', 'jefe_area', 'jefe de área',
    ];

    private const PUESTO_DECISION = [
        'Coordinador', 'Jefe de Área', 'coordinador', 'jefe_area', 'jefe de área',
    ];

    public function viewAny(User $user): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_CONSULTA);
    }

    public function view(User $user, Documento $documento): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_CONSULTA);
    }

    public function solicitarCambioEstado(User $user, Documento $documento, string $estado): bool
    {
        $user->loadMissing('puesto');
        $documento->loadMissing('estado');

        return in_array($estado, self::ESTADOS_CON_APROBACION, true)
            && $documento->estado?->esdo_estado_documento === 'En revisión'
            && $user->esPuesto('Supervisor', 'supervisor');
    }

    public function aprobarCambioEstado(User $user, Documento $documento): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_DECISION);
    }

    public function cambiarEstadoDirectamente(User $user, Documento $documento, int|string $estadoId): bool
    {
        $user->loadMissing('puesto');
        $documento->loadMissing('estado');

        $estado = EstadoDocumento::find($estadoId);

        return $documento->estado?->esdo_estado_documento === 'En revisión'
            && in_array($estado?->esdo_estado_documento, self::ESTADOS_CON_APROBACION, true)
            && $user->esPuesto(...self::PUESTO_DECISION);
    }

    public function create(User $user): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_GESTION);
    }

    public function update(User $user, Documento $documento): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_GESTION);
    }

    public function delete(User $user, Documento $documento): bool
    {
        $user->loadMissing('puesto');
        $documento->loadMissing('estado');

        return $user->esPuesto(...self::PUESTO_GESTION)
            && $documento->estado?->esdo_estado_documento === 'Cancelado';
    }

    public function restore(User $user, Documento $documento): bool
    {
        return false;
    }

    public function forceDelete(User $user, Documento $documento): bool
    {
        return false;
    }
}

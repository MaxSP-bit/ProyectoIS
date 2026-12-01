<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\User;

class DocumentoPolicy
{
    private const PUESTO_CONSULTA = [
        'Auditor', 'Supervisor', 'Coordinador', 'Jefe de Área',
        'auditor', 'supervisor', 'coordinador', 'jefe_area', 'jefe de área',
    ];

    private const PUESTO_GESTION = [
        'Supervisor', 'Coordinador', 'Jefe de Área',
        'supervisor', 'coordinador', 'jefe_area', 'jefe de área',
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
<?php

namespace App\Policies;

use App\Models\Oficio;
use App\Models\User;

class OficioPolicy
{
    private const PUESTO_CONSULTA = [
        'Jefe de Área', 'Supervisor', 'Auditor', 'Coordinador',
        'jefe_area', 'supervisor', 'auditor', 'coordinador', 'jefe de área',
    ];

    private const PUESTO_GESTION = [
        'Jefe de Área', 'Supervisor', 'Coordinador',
        'jefe_area', 'supervisor', 'coordinador', 'jefe de área',
    ];

    public function viewAny(User $user): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_CONSULTA);
    }

    public function view(User $user, Oficio $oficio): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_CONSULTA);
    }

    public function create(User $user): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_GESTION);
    }

    public function update(User $user, Oficio $oficio): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_GESTION);
    }

    public function delete(User $user, Oficio $oficio): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto(...self::PUESTO_GESTION)
            && $oficio->ofic_estado === 'Cancelado';
    }

    public function restore(User $user, Oficio $oficio): bool
    {
        return false;
    }

    public function forceDelete(User $user, Oficio $oficio): bool
    {
        return false;
    }
}
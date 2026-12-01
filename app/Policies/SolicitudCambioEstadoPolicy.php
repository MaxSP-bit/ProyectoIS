<?php

namespace App\Policies;

use App\Models\SolicitudCambioEstado;
use App\Models\User;

class SolicitudCambioEstadoPolicy
{
    public function viewAny(User $user): bool
    {
        $user->loadMissing('puesto');

        return $user->esPuesto('Coordinador', 'Jefe de Área');
    }

    public function view(User $user, SolicitudCambioEstado $solicitudCambioEstado): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SolicitudCambioEstado $solicitudCambioEstado): bool
    {
        return false;
    }

    public function delete(User $user, SolicitudCambioEstado $solicitudCambioEstado): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\Core\User;
use App\Models\Core\CashSession;

class CashSessionPolicy
{
    public function close(User $usuario, CashSession $sesion): bool
    {
        if ($sesion->operator_id === $usuario->id) {
            return true;
        }

        return $usuario->can_force_close_cash === true;
    }

    public function forceClose(User $usuario): bool
    {
        return $usuario->can_force_close_cash === true;
    }

    public function reviewDiscrepancy(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        return $empleado && $empleado->role?->name === 'Admin';
    }
}

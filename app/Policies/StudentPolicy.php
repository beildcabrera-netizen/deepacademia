<?php

namespace App\Policies;

use App\Models\Core\User;

class StudentPolicy
{
    public function viewAny(User $usuario): bool
    {
        return true;
    }

    public function create(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        return $empleado && in_array($empleado->role?->name, ['Admin', 'Recepcionista/Cajero']);
    }

    public function update(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        return $empleado && in_array($empleado->role?->name, ['Admin', 'Recepcionista/Cajero']);
    }
}

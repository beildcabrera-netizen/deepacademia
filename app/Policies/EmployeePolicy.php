<?php

namespace App\Policies;

use App\Models\Core\User;
use App\Models\Core\Employee;

class EmployeePolicy
{
    public function create(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        if (!$empleado) return false;

        return in_array($empleado->role?->name, ['Admin', 'Recepcionista/Cajero']);
    }

    public function update(User $usuario, Employee $empleado): bool
    {
        $empleadoAuth = $usuario->person?->employee;
        if (!$empleadoAuth) return false;

        if ($empleadoAuth->role?->name === 'Admin') return true;

        if ($empleadoAuth->role?->name === 'Recepcionista/Cajero') {
            if ($empleado->role?->name === 'Admin') return false;
            return true;
        }

        return false;
    }

    public function delete(User $usuario, Employee $empleado): bool
    {
        $empleadoAuth = $usuario->person?->employee;
        if (!$empleadoAuth) return false;

        if ($empleadoAuth->role?->name !== 'Admin') return false;

        if ($empleado->role?->name === 'Admin') return false;

        return true;
    }

    public function assignAdminRole(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        return $empleado && $empleado->role?->name === 'Admin';
    }

    public function createFixedSalary(User $usuario): bool
    {
        $empleado = $usuario->person?->employee;
        return $empleado && $empleado->role?->name === 'Admin';
    }
}

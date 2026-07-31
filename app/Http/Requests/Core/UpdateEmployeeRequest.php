<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Core\Role;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $empleado = $this->route('empleado');

        return auth()->user()?->can('update', $empleado);
    }

    public function rules(): array
    {
        $empleado = $this->route('empleado');
        $usuario = auth()->user();
        $rolAdmin = Role::where('name', 'Admin')->first();

        $rules = [
            'role_id' => 'required|exists:roles,id',
            'hire_date' => 'nullable|date',
            'salary_type' => 'required|in:none,hourly,daily,weekly,biweekly,monthly',
            'payment_basis' => 'required|in:none,attendance_hours,fixed_amount,mixed',
            'hourly_rate' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'fixed_salary_amount' => 'nullable|numeric|min:0',
            'attendance_required' => 'boolean',
            'is_active' => 'boolean',
            'can_force_close_cash' => 'boolean',
            'can_approve_discounts' => 'boolean',
        ];

        if ($usuario?->esRecepcionista()) {
            if ($empleado->role?->name === 'Admin') {
                abort(403, 'No puedes modificar a un Administrador.');
            }

            $rules['salary_type'] = 'required|in:none,hourly,daily';
            $rules['role_id'] = 'required|exists:roles,id|not_in:' . $rolAdmin?->id;
            $rules['is_active'] = 'prohibited';
            $rules['can_force_close_cash'] = 'prohibited';
            $rules['can_approve_discounts'] = 'prohibited';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Debes asignar un rol.',
            'role_id.not_in' => 'No tienes permiso para asignar el rol de Administrador.',
            'salary_type.in' => 'El tipo de salario seleccionado no está permitido para tu rol.',
        ];
    }
}

<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Core\Role;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $rules = [
            'person_id' => 'required|exists:people,id',
            'role_id' => 'required|exists:roles,id',
            'hire_date' => 'nullable|date',
            'salary_type' => 'required|in:none,hourly,daily,weekly,biweekly,monthly',
            'payment_basis' => 'required|in:none,attendance_hours,fixed_amount,mixed',
            'hourly_rate' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'fixed_salary_amount' => 'nullable|numeric|min:0',
            'attendance_required' => 'boolean',
            'is_active' => 'boolean',
            'can_login' => 'boolean',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'nullable|string|min:6',
        ];

        $usuario = auth()->user();
        $rolAdmin = Role::where('name', 'Admin')->first();

        if ($usuario?->esRecepcionista()) {
            $rules['salary_type'] = 'required|in:none,hourly,daily';
            $rules['role_id'] = 'required|exists:roles,id|not_in:' . $rolAdmin?->id;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'person_id.required' => 'Debes seleccionar una persona.',
            'role_id.required' => 'Debes asignar un rol.',
            'role_id.not_in' => 'No tienes permiso para asignar el rol de Administrador.',
            'salary_type.in' => 'El tipo de salario seleccionado no está permitido para tu rol.',
        ];
    }
}

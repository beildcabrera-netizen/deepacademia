<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class StorePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'employee_id'        => 'required|exists:employees,id',
            'period_description' => 'required|string|max:255',
            'period_start'       => 'nullable|date',
            'period_end'         => 'nullable|date|after_or_equal:period_start',
            'amount_paid'        => 'required|numeric|min:0',
            'notes'              => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required'        => 'Debes seleccionar un empleado.',
            'period_description.required' => 'La descripción del período es obligatoria.',
            'amount_paid.required'        => 'El monto pagado es obligatorio.',
        ];
    }
}

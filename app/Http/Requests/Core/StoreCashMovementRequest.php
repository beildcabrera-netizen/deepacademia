<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'module' => 'required|in:academy,store',
            'type' => 'required|in:withdrawal,expense,adjustment',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|min:3|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'module.required' => 'Selecciona el módulo del movimiento.',
            'type.required' => 'Selecciona el tipo de movimiento.',
            'amount.required' => 'Indica el monto del movimiento.',
            'amount.min' => 'El monto debe ser mayor a cero.',
            'reason.required' => 'Describe el motivo del movimiento.',
            'reason.min' => 'La razón debe tener al menos 3 caracteres.',
        ];
    }
}

<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashOpeningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'opening_amount' => 'required|numeric|min:0',
            'shift' => 'required|in:morning,afternoon,night',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'opening_amount.required' => 'Indica el monto de apertura (fondo inicial).',
            'opening_amount.min' => 'El monto de apertura no puede ser negativo.',
            'shift.required' => 'Selecciona el turno de la sesión.',
        ];
    }
}

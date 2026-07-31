<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class CloseCashRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'closing_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'force' => 'sometimes|boolean',
            'force_close_notes' => 'required_if:force,1|nullable|string|min:10|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'closing_amount.required' => 'Indica el monto contado al cierre.',
            'closing_amount.min' => 'El monto contado no puede ser negativo.',
            'force_close_notes.required_if' => 'Explica el motivo del cierre forzado (mínimo 10 caracteres).',
            'force_close_notes.min' => 'Explica el motivo del cierre forzado (mínimo 10 caracteres).',
        ];
    }
}

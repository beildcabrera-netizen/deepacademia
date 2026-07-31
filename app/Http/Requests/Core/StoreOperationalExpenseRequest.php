<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class StoreOperationalExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'category'     => 'required|string|max:100',
            'description'  => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'category.required'      => 'La categoría es obligatoria.',
            'description.required'   => 'La descripción es obligatoria.',
            'amount.required'        => 'El monto es obligatorio.',
            'amount.min'             => 'El monto debe ser mayor a cero.',
            'expense_date.required'  => 'La fecha es obligatoria.',
        ];
    }
}

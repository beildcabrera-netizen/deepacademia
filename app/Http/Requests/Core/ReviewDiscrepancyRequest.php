<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class ReviewDiscrepancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->esAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'notes' => 'required|string|min:3|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required' => 'Describe cómo se resolvió la discrepancia.',
            'notes.min' => 'La nota debe tener al menos 3 caracteres.',
        ];
    }
}

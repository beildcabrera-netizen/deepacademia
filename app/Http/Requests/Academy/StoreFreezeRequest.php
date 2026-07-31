<?php

namespace App\Http\Requests\Academy;

use Illuminate\Foundation\Http\FormRequest;

class StoreFreezeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => 'required|exists:academy_enrollments,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days_requested' => 'required|integer|min:1',
            'days_approved' => 'required|integer|min:1',
            'notes' => 'required|string|min:5',
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio.',
            'notes.required' => 'La justificación es obligatoria.',
            'notes.min' => 'La justificación debe tener al menos 5 caracteres.',
        ];
    }
}

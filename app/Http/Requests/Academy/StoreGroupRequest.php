<?php

namespace App\Http\Requests\Academy;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'schedule_start' => 'required|date_format:H:i',
            'schedule_end' => 'required|date_format:H:i|after:schedule_start',
            'days_of_week' => 'required|string|max:20',
            'max_capacity' => 'required|integer|min:1',
            'professor_id' => 'nullable|exists:employees,id',
            'tolerance_minutes' => 'required|integer|min:0|max:60',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'schedule_end.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
            'days_of_week.required' => 'Debes seleccionar al menos un día de la semana.',
        ];
    }
}

<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $alumnoId = $this->route('alumno')?->id ?? 'NULL';

        return [
            'person_id' => "required|exists:people,id|unique:students,person_id,{$alumnoId}",
            'enrollment_date' => 'nullable|date',
            'tutor_name' => 'nullable|string|max:100',
            'tutor_phone' => 'nullable|string|max:20',
            'tutor_relationship' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'person_id.unique' => 'Esta persona ya está registrada como alumno.',
        ];
    }
}

<?php

namespace App\Http\Requests\Academy;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'group_id' => 'required|exists:academy_groups,id',
            'plan_id' => 'required|exists:academy_plans,id',
            'start_date' => 'required|date',
            'price_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,card',
            'promotion_id' => 'nullable|exists:academy_promotions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Debes seleccionar un alumno.',
            'group_id.required' => 'Debes seleccionar un grupo.',
            'plan_id.required' => 'Debes seleccionar un plan.',
        ];
    }
}

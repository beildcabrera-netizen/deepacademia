<?php

namespace App\Http\Requests\Academy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'code' => ['required', 'string', 'max:20', Rule::unique('academy_promotions', 'code')->ignore($this->route('promocion')?->id)],
            'type' => 'required|in:percentage,fixed_amount,bogo,custom',
            'value' => 'nullable|numeric|min:0',
            'applies_to' => 'required|in:enrollment,plan,product',
            'plan_id' => 'nullable|exists:academy_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'max_uses' => 'nullable|integer|min:1',
            'requires_condition' => 'required|in:none,bring_friend,min_months,max_months',
            'condition_value' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}

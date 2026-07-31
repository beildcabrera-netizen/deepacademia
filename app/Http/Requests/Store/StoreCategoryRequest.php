<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('store_categories', 'name')->ignore($this->route('categoria')?->id)],
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }
}

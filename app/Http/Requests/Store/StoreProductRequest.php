<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $productoId = $this->route('producto')?->id;

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('store_products', 'code')->ignore($productoId)],
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:store_categories,id',
            'sale_price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'has_variants' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}

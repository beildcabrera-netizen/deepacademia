<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $proveedorId = $this->route('proveedor')?->id;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('store_suppliers', 'name')->ignore($proveedorId)],
            'contact_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => ['nullable', 'email', 'max:100', Rule::unique('store_suppliers', 'email')->ignore($proveedorId)],
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }
}

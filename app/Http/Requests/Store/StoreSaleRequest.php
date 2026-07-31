<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'payment_method' => 'required|in:cash,transfer,card,mixed',
            'monto_efectivo' => 'required_if:payment_method,mixed|nullable|numeric|min:0',
            'monto_transferencia' => 'required_if:payment_method,mixed|nullable|numeric|min:0',
            'monto_tarjeta' => 'required_if:payment_method,mixed|nullable|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:store_products,id',
            'items.*.variant_id' => 'nullable|integer|exists:store_product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Debes agregar al menos un producto al carrito.',
            'items.min' => 'Debes agregar al menos un producto al carrito.',
            'payment_method.required' => 'Selecciona un método de pago.',
        ];
    }
}

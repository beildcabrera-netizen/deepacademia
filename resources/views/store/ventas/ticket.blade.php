@extends('layouts.app')

@section('titulo', 'Ticket ' . $venta->ticket_number)

@section('contenido')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🧾 Ticket de Venta</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('ventas.ticket-pdf', $venta) }}" tipo="primario">Descargar PDF</x-boton>
            <x-boton tipoHtml="button" tipo="secundario" onclick="window.print()">Imprimir</x-boton>
            <x-boton href="{{ route('ventas.pos') }}" tipo="blanco">Nueva Venta</x-boton>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6 max-w-md mx-auto">
        <div class="text-center border-b pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-800">🏊‍♂️ Academia + Tienda</h2>
            <p class="text-sm text-gray-500">Ticket: {{ $venta->ticket_number }}</p>
            <p class="text-sm text-gray-500">{{ $venta->created_at->format('d/m/Y H:i') }}</p>
            <p class="text-sm text-gray-500">Atendido por: {{ $venta->cashSession?->operator?->person?->full_name ?? 'N/A' }}</p>
        </div>

        <table class="w-full text-sm mb-4">
            <thead>
                <tr class="text-gray-500 text-xs uppercase border-b">
                    <th class="text-left py-1">Producto</th>
                    <th class="text-center py-1">Cant.</th>
                    <th class="text-center py-1">P. Unit</th>
                    <th class="text-right py-1">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->items as $item)
                <tr>
                    <td class="py-1 text-gray-800">
                        {{ $item->product?->name ?? 'N/A' }}
                        @if($item->variant)
                        <span class="text-gray-500 text-xs"> ({{ $item->variant->variant_name }})</span>
                        @endif
                    </td>
                    <td class="py-1 text-center text-gray-600">{{ $item->quantity }}</td>
                    <td class="py-1 text-center text-gray-600">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="py-1 text-right text-gray-800 font-medium">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t pt-3 space-y-1 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>${{ number_format($venta->total + $venta->discount_amount, 2) }}</span>
            </div>
            @if($venta->discount_amount > 0)
            <div class="flex justify-between text-gray-600">
                <span>Descuento</span>
                <span>-${{ number_format($venta->discount_amount, 2) }}</span>
            </div>
            @endif
            <div class="flex justify-between text-lg font-bold text-gray-800">
                <span>Total</span>
                <span>${{ number_format($venta->total, 2) }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Método de pago</span>
                <span>
                    @switch($venta->payment_method)
                        @case('cash') Efectivo @break
                        @case('transfer') Transferencia @break
                        @case('card') Tarjeta @break
                        @case('mixed') Mixto @break
                        @default {{ $venta->payment_method }}
                    @endswitch
                </span>
            </div>
        </div>

        <div class="text-center text-xs text-gray-400 border-t mt-4 pt-3">
            ¡Gracias por su compra!
        </div>
    </div>
</div>
@endsection

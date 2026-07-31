@extends('layouts.app')

@section('titulo', 'Orden de Compra #' . $orden->id)

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📋 Orden de Compra #{{ $orden->id }}</h1>
        <div class="flex gap-3">
            @if($orden->status === 'pending')
            <form action="{{ route('ordenes.recibir', $orden) }}" method="POST" class="inline" onsubmit="return confirm('¿Recibir esta orden y actualizar el stock?');">
                @csrf
                <x-boton tipoHtml="submit" tipo="exito">✓ Recibir</x-boton>
            </form>
            <form action="{{ route('ordenes.cancelar', $orden) }}" method="POST" class="inline" onsubmit="return confirm('¿Cancelar esta orden?');">
                @csrf
                <x-boton tipoHtml="submit" tipo="peligro">Cancelar</x-boton>
            </form>
            @endif
            <x-boton href="{{ route('ordenes.index') }}" tipo="blanco">Volver</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <div class="bg-white rounded-xl shadow-sm border p-6">
        <dl class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
            <div>
                <dt class="text-gray-500">Proveedor</dt>
                <dd class="font-medium mt-1">{{ $orden->supplier?->name ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Fecha de la orden</dt>
                <dd class="mt-1">{{ $orden->order_date->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Creada por</dt>
                <dd class="mt-1">{{ $orden->creator?->person?->full_name ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Estado</dt>
                <dd class="mt-1">
                    @if($orden->status === 'pending')
                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                    @elseif($orden->status === 'received')
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Recibida {{ $orden->received_date ? 'el ' . $orden->received_date->format('d/m/Y') : '' }}</span>
                    @else
                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelada</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <x-tabla :cabeceras="['Producto', 'Variante', 'Cantidad', 'Costo unit.', 'Subtotal']">
        @forelse($orden->items as $item)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $item->product?->name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $item->variant?->variant_name ?? '—' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $item->quantity }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($item->unit_cost, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                Esta orden no tiene productos
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="flex justify-end">
        <div class="bg-white rounded-xl shadow-sm border p-6 text-right">
            <div class="text-sm text-gray-500 mb-1">Total de la orden</div>
            <div class="text-3xl font-bold text-gray-800">${{ number_format($orden->total, 2) }}</div>
        </div>
    </div>
</div>
@endsection

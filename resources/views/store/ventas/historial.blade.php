@extends('layouts.app')

@section('titulo', 'Historial de Ventas')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🧾 Historial de Ventas</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('ventas.pos') }}" tipo="primario">+ Nueva Venta</x-boton>
            <x-boton href="{{ route('store.index') }}" tipo="blanco">Panel Tienda</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Ticket', 'Fecha', 'Operador', 'Método', 'Descuento', 'Total', 'Acciones']">
        @forelse($ventas as $venta)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $venta->ticket_number }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $venta->cashSession?->operator?->person?->full_name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                    @switch($venta->payment_method)
                        @case('cash') Efectivo @break
                        @case('transfer') Transferencia @break
                        @case('card') Tarjeta @break
                        @case('mixed') Mixto @break
                        @default {{ $venta->payment_method }}
                    @endswitch
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($venta->discount_amount, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">${{ number_format($venta->total, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('ventas.ticket', $venta) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver Ticket</a>
                <a href="{{ route('ventas.ticket-pdf', $venta) }}" class="text-indigo-600 hover:text-indigo-900">PDF</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                No hay ventas registradas
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $ventas->links() }}
    </div>
</div>
@endsection

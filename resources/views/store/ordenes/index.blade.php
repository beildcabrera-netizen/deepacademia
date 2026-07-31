@extends('layouts.app')

@section('titulo', 'Órdenes de Compra')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📋 Órdenes de Compra</h1>
        <x-boton href="{{ route('ordenes.create') }}" tipo="primario">
            + Nueva Orden
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['N°', 'Proveedor', 'Fecha', 'Total', 'Estado', 'Creada por', 'Acciones']">
        @forelse($ordenes as $orden)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $orden->id }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $orden->supplier?->name ?? 'N/A' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $orden->order_date->format('d/m/Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($orden->total, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($orden->status === 'pending')
                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                @elseif($orden->status === 'received')
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Recibida</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelada</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $orden->creator?->person?->full_name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('ordenes.show', $orden) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                No hay órdenes de compra
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $ordenes->links() }}
    </div>
</div>
@endsection

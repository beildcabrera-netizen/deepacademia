@extends('layouts.app')

@section('titulo', 'Inventario')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Movimientos de Inventario</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('inventario.ajuste') }}" tipo="primario">+ Ajustar Stock</x-boton>
            <x-boton href="{{ route('inventario.alertas') }}" tipo="secundario">⚠️ Alertas</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Fecha', 'Producto', 'Variante', 'Tipo', 'Cantidad', 'Motivo', 'Referencia', 'Usuario']">
        @forelse($movimientos as $mov)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $mov->created_at->format('d/m/Y H:i') }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $mov->product?->name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $mov->variant?->variant_name ?? '—' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($mov->type === 'entry')
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Entrada</span>
                @elseif($mov->type === 'exit')
                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Salida</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Ajuste</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $mov->quantity }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mov->reason }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mov->reference_document ?? 'N/A' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $mov->madeBy?->person?->full_name ?? 'Sistema' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                No hay movimientos registrados
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $movimientos->links() }}
    </div>
</div>
@endsection

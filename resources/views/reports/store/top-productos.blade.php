@extends('layouts.app')

@section('titulo', 'Top Productos - Tienda')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Top 10 Productos Vendidos</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.store.top-productos', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.store.top-productos', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 items-end bg-white p-4 rounded-xl shadow-sm">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Fin</label>
            <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="border rounded-lg px-3 py-2">
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <x-tabla :cabeceras="['#', 'Producto', 'Total Vendido', 'Total Ingreso']">
        @forelse($top as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm">{{ $index + 1 }}</td>
                <td class="px-6 py-3 text-sm font-medium">{{ $item->name }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">{{ $item->total_vendido }}</td>
                <td class="px-6 py-3 text-sm font-mono">${{ number_format($item->total_ingreso, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

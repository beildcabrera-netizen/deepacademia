@extends('layouts.app')

@section('titulo', 'Stock Bajo - Tienda')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Productos con Stock Bajo</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.store.stock-bajo', ['export' => 'csv']) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.store.stock-bajo', ['export' => 'excel']) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.store.stock-bajo', ['export' => 'pdf']) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
        </div>
    </div>

    <x-tabla :cabeceras="['Código', 'Producto', 'Categoría', 'Stock', 'Stock Mínimo', 'Estado']">
        @forelse($productos as $producto)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-mono">{{ $producto->code }}</td>
                <td class="px-6 py-3 text-sm font-medium">{{ $producto->name }}</td>
                <td class="px-6 py-3 text-sm">{{ $producto->category?->name ?? '—' }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">{{ $producto->stock }}</td>
                <td class="px-6 py-3 text-sm font-mono">{{ $producto->min_stock }}</td>
                <td class="px-6 py-3 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $producto->stock <= 0 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $producto->stock <= 0 ? 'Agotado' : 'Stock bajo' }}
                    </span>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Sin productos con stock bajo</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

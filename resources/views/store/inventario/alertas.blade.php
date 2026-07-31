@extends('layouts.app')

@section('titulo', 'Alertas de Stock')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">⚠️ Alertas de Stock</h1>
        <x-boton href="{{ route('inventario.index') }}" tipo="blanco">Volver a Inventario</x-boton>
    </div>

    <x-alerta tipo="advertencia" mensaje="Productos que alcanzaron o superaron su stock mínimo, o que están agotados." />

    <div class="bg-white rounded-xl shadow-sm border">
        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">Productos con stock bajo o agotado</h2>
        </div>
        <x-tabla :cabeceras="['Código', 'Nombre', 'Categoría', 'Stock', 'Stock mínimo', 'Estado']">
            @forelse($productos as $producto)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $producto->code }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    <a href="{{ route('productos.show', $producto) }}" class="text-blue-600 hover:text-blue-900">{{ $producto->name }}</a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $producto->category?->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $producto->stock }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $producto->min_stock }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($producto->stock <= 0)
                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Agotado</span>
                    @else
                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Stock bajo</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                    No hay productos con stock bajo
                </td>
            </tr>
            @endforelse
        </x-tabla>
    </div>

    <div class="bg-white rounded-xl shadow-sm border">
        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">Variantes agotadas</h2>
        </div>
        <x-tabla :cabeceras="['Producto', 'Variante', 'SKU', 'Stock', 'Estado']">
            @forelse($variantes as $variante)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $variante->product?->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $variante->variant_name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $variante->sku }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $variante->stock }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Agotada</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    No hay variantes agotadas
                </td>
            </tr>
            @endforelse
        </x-tabla>
    </div>

    <div>
        <x-boton href="{{ route('ordenes.create') }}" tipo="primario">Crear Orden de Compra</x-boton>
    </div>
</div>
@endsection

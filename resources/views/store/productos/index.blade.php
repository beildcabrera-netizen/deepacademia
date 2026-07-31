@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📦 Productos</h1>
        <x-boton href="{{ route('productos.create') }}" tipo="primario">
            + Nuevo Producto
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Buscar por nombre o código..."
            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <x-boton tipoHtml="submit" tipo="secundario">Buscar</x-boton>
        @if(request('q'))
        <x-boton href="{{ route('productos.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Imagen', 'Código', 'Nombre', 'Categoría', 'Precio', 'Stock', 'Estado', 'Acciones']">
        @forelse($productos as $producto)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                @if($producto->image)
                <img src="{{ asset('storage/' . $producto->image) }}" alt="{{ $producto->name }}" class="h-10 w-10 rounded object-cover">
                @else
                <span class="text-gray-300 text-sm">Sin foto</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $producto->code }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $producto->name }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $producto->category?->name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                ${{ number_format($producto->sale_price, 2) }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $producto->stock <= 0 ? 'bg-red-100 text-red-800' : ($producto->stock <= $producto->min_stock ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                    {{ $producto->stock }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($producto->is_active)
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activo</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactivo</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('productos.show', $producto) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('productos.edit', $producto) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                No hay productos registrados
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
</div>
@endsection

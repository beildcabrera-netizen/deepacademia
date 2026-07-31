@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🏷️ Categorías</h1>
        <x-boton href="{{ route('categorias.create') }}" tipo="primario">
            + Nueva Categoría
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Nombre', 'Descripción', 'Productos', 'Estado', 'Acciones']">
        @forelse($categorias as $categoria)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $categoria->name }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $categoria->description ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $categoria->products_count }} productos
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($categoria->is_active)
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activa</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactiva</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('categorias.edit', $categoria) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                No hay categorías registradas
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $categorias->links() }}
    </div>
</div>
@endsection

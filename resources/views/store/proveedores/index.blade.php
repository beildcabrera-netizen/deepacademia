@extends('layouts.app')

@section('titulo', 'Proveedores')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🚚 Proveedores</h1>
        <x-boton href="{{ route('proveedores.create') }}" tipo="primario">
            + Nuevo Proveedor
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Nombre', 'Contacto', 'Teléfono', 'Email', 'Órdenes', 'Estado', 'Acciones']">
        @forelse($proveedores as $proveedor)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $proveedor->name }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $proveedor->contact_name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $proveedor->phone ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $proveedor->email ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $proveedor->purchase_orders_count }} órdenes
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($proveedor->is_active)
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activo</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactivo</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('proveedores.show', $proveedor) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('proveedores.edit', $proveedor) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este proveedor?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                No hay proveedores registrados
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $proveedores->links() }}
    </div>
</div>
@endsection

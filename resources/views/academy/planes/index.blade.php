@extends('layouts.app')

@section('titulo', 'Planes de Natación')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📋 Planes de Natación</h1>
        <x-boton href="{{ route('planes.create') }}" tipo="primario">+ Nuevo Plan</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Nombre', 'Tipo', 'Precio', 'Duración', 'Estado', 'Acciones']">
        @forelse($planes as $plan)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 font-medium text-gray-900">{{ $plan->name }}</td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 text-xs rounded-full {{ $plan->type === 'regular' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ ucfirst($plan->type) }}
                </span>
                @if($plan->subtype)
                <span class="text-xs text-gray-500 block">{{ $plan->subtype }}</span>
                @endif
            </td>
            <td class="px-6 py-4 font-mono">${{ number_format($plan->price, 2) }}</td>
            <td class="px-6 py-4">{{ $plan->duration_days }} días</td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 text-xs rounded-full {{ $plan->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $plan->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </td>
            <td class="px-6 py-4 text-sm font-medium">
                <a href="{{ route('planes.show', $plan) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('planes.edit', $plan) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay planes registrados</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $planes->links() }}</div>
</div>
@endsection

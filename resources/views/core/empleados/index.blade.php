@extends('layouts.app')

@section('titulo', 'Empleados')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💼 Empleados</h1>
        <x-boton href="{{ route('empleados.create') }}" tipo="primario">
            + Nuevo Empleado
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Persona', 'Rol', 'Tipo Salario', 'Estado', 'Acciones']">
        @forelse($empleados as $empleado)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $empleado->person?->full_name }}</div>
                        <div class="text-sm text-gray-500">CI: {{ $empleado->person?->ci_number }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $empleado->role?->name === 'Admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ $empleado->role?->name ?? 'Sin rol' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $empleado->salary_type }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full {{ $empleado->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $empleado->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('empleados.show', $empleado) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('empleados.edit', $empleado) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay empleados registrados</td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $empleados->links() }}</div>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Gestión de Personas')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">👥 Personas</h1>
        <x-boton href="{{ route('personas.create') }}" tipo="primario">
            + Nueva Persona
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2">
        <input type="text" name="busqueda" value="{{ $busqueda }}"
            placeholder="Buscar por CI, nombre o teléfono..."
            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <x-boton tipoHtml="submit" tipo="secundario">Buscar</x-boton>
        @if($busqueda)
        <x-boton href="{{ route('personas.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['CI', 'Nombre Completo', 'Teléfono', 'Rol', 'Tarjeta', 'Acciones']">
        @forelse($personas as $persona)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $persona->ci_number }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                {{ $persona->full_name }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $persona->phone ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($persona->employee)
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $persona->employee->role?->name === 'Admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ $persona->employee->role?->name ?? 'Empleado' }}
                </span>
                @elseif($persona->student)
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Alumno</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Persona</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                @if($persona->card)
                <span class="text-green-600">✓ {{ $persona->card->barcode }}</span>
                @else
                <span class="text-gray-400">Sin tarjeta</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('personas.show', $persona) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('personas.edit', $persona) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                No hay personas registradas
            </td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $personas->links() }}
    </div>
</div>
@endsection

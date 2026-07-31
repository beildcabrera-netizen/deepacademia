@extends('layouts.app')

@section('titulo', 'Alumnos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🏊‍♂️ Alumnos</h1>
        <x-boton href="{{ route('alumnos.create') }}" tipo="primario">
            + Nuevo Alumno
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2">
        <input type="text" name="busqueda" value="{{ $busqueda }}"
            placeholder="Buscar por nombre o CI..."
            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <x-boton tipoHtml="submit" tipo="secundario">Buscar</x-boton>
        @if($busqueda)
        <x-boton href="{{ route('alumnos.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Alumno', 'CI', 'Tutor', 'Grupo Actual', 'Estado', 'Acciones']">
        @forelse($alumnos as $alumno)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ $alumno->person?->full_name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $alumno->person?->ci_number }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $alumno->tutor_name ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                @if($alumno->enrollments->first()?->group)
                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                    {{ $alumno->enrollments->first()->group->name }}
                </span>
                @else
                <span class="text-gray-400">Sin grupo</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full {{ $alumno->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $alumno->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('alumnos.show', $alumno) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('alumnos.edit', $alumno) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay alumnos registrados</td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $alumnos->links() }}</div>
</div>
@endsection

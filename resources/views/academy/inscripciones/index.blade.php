@extends('layouts.app')

@section('titulo', 'Inscripciones')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📑 Inscripciones</h1>
        <x-boton href="{{ route('inscripciones.wizard-paso1') }}" tipo="primario">+ Nueva Inscripción</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2">
        <input type="text" name="busqueda" value="{{ $busqueda }}" placeholder="Buscar por alumno o CI..." class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <x-boton tipoHtml="submit" tipo="secundario">Buscar</x-boton>
        @if($busqueda)
        <x-boton href="{{ route('inscripciones.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Alumno', 'Plan', 'Grupo', 'Inicio', 'Fin', 'Estado', 'Acciones']">
        @forelse($inscripciones as $inscripcion)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ $inscripcion->student?->person?->full_name }}</div>
                <div class="text-xs text-gray-500">CI: {{ $inscripcion->student?->person?->ci_number }}</div>
            </td>
            <td class="px-6 py-4 text-sm">{{ $inscripcion->plan?->name }}</td>
            <td class="px-6 py-4 text-sm">{{ $inscripcion->group?->name }}</td>
            <td class="px-6 py-4 text-sm">{{ $inscripcion->start_date?->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm">{{ $inscripcion->end_date?->format('d/m/Y') }}</td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 text-xs rounded-full
                {{ $inscripcion->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                {{ $inscripcion->status === 'frozen' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $inscripcion->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}
                {{ $inscripcion->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                {{ ucfirst($inscripcion->status) }}
                </span>
            </td>
            <td class="px-6 py-4 text-sm font-medium">
                <a href="{{ route('inscripciones.show', $inscripcion) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No hay inscripciones</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $inscripciones->links() }}</div>
</div>
@endsection

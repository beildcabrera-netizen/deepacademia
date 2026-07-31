@extends('layouts.app')

@section('titulo', 'Grupos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">👥 Grupos de Natación</h1>
        <x-boton href="{{ route('grupos.create') }}" tipo="primario">+ Nuevo Grupo</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Nombre', 'Horario', 'Días', 'Cupo', 'Profesor', 'Acciones']">
        @forelse($grupos as $grupo)
        @php
        $inscritos = $grupo->activos ?? 0;
        $ocupacion = $grupo->max_capacity > 0 ? ($inscritos / $grupo->max_capacity) * 100 : 0;
        @endphp
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 font-medium text-gray-900">{{ $grupo->name }}</td>
            <td class="px-6 py-4 text-sm">
                {{ $grupo->schedule_start?->format('H:i') }} - {{ $grupo->schedule_end?->format('H:i') }}
                <span class="text-xs text-gray-500 block">±{{ $grupo->tolerance_minutes }} min tolerancia</span>
            </td>
            <td class="px-6 py-4 text-sm">{{ $grupo->days_of_week }}</td>
            <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                    <div class="w-16 bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min($ocupacion, 100) }}%"></div>
                    </div>
                    <span class="text-xs {{ $ocupacion >= 90 ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                        {{ $inscritos }}/{{ $grupo->max_capacity }}
                    </span>
                    @if($ocupacion >= 90)
                    <span class="text-xs text-red-600">⚠️</span>
                    @endif
                </div>
            </td>
            <td class="px-6 py-4 text-sm">{{ $grupo->professor?->person?->full_name ?? 'Sin asignar' }}</td>
            <td class="px-6 py-4 text-sm font-medium">
                <a href="{{ route('grupos.show', $grupo) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <a href="{{ route('grupos.edit', $grupo) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay grupos registrados</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $grupos->links() }}</div>
</div>
@endsection

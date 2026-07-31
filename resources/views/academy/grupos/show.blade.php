@extends('layouts.app')

@section('titulo', 'Grupo: ' . $grupo->name)

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $grupo->name }}</h1>
                <p class="text-gray-500 text-sm mt-1">
                    {{ $grupo->schedule_start?->format('H:i') }} - {{ $grupo->schedule_end?->format('H:i') }}
                    · {{ $grupo->days_of_week }}
                </p>
                <p class="text-gray-500 text-sm mt-1">
                    Profesor: {{ $grupo->professor?->person?->full_name ?? 'Sin asignar' }}
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $grupo->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $grupo->is_active ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Cupo</p>
                <p class="text-lg font-bold text-gray-800">{{ $grupo->enrollments->where('status', 'active')->count() }}/{{ $grupo->max_capacity }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Ocupación</p>
                <p class="text-lg font-bold {{ $ocupacion >= 90 ? 'text-red-600' : 'text-blue-600' }}">{{ $ocupacion }}%</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tolerancia</p>
                <p class="text-lg font-bold text-gray-800">±{{ $grupo->tolerance_minutes }} min</p>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton href="{{ route('grupos.edit', $grupo) }}" tipo="secundario">✏️ Editar</x-boton>
            <x-boton href="{{ route('grupos.index') }}" tipo="blanco">Volver</x-boton>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📑 Alumnos Inscritos</h2>
        <x-tabla :cabeceras="['Alumno', 'CI', 'Plan', 'Inicio', 'Fin', 'Estado']">
            @forelse($grupo->enrollments->where('status', 'active') as $inscripcion)
            <tr>
                <td class="px-6 py-3 text-sm font-medium">{{ $inscripcion->student?->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->student?->person?->ci_number }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->plan?->name }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->start_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->end_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activo</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Sin alumnos inscritos</td></tr>
            @endforelse
        </x-tabla>
    </div>
</div>
@endsection

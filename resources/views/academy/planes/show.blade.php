@extends('layouts.app')

@section('titulo', 'Plan: ' . $plan->name)

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $plan->name }}</h1>
                <p class="text-gray-500 text-sm mt-1">{{ ucfirst($plan->type) }}@if($plan->subtype) · {{ $plan->subtype }}@endif</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $plan->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $plan->is_active ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Precio</p>
                <p class="text-lg font-bold text-gray-800">${{ number_format($plan->price, 2) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Duración</p>
                <p class="text-lg font-bold text-gray-800">{{ $plan->duration_days }} días</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Inscritos</p>
                <p class="text-lg font-bold text-gray-800">{{ $plan->enrollments->count() }}</p>
            </div>
        </div>

        @if($plan->description)
        <p class="text-sm text-gray-600 mt-4">{{ $plan->description }}</p>
        @endif

        <div class="mt-6 flex gap-3">
            <x-boton href="{{ route('planes.edit', $plan) }}" tipo="secundario">✏️ Editar</x-boton>
            <x-boton href="{{ route('planes.index') }}" tipo="blanco">Volver</x-boton>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📑 Inscripciones de este Plan</h2>
        <x-tabla :cabeceras="['Alumno', 'Grupo', 'Inicio', 'Fin', 'Estado']">
            @forelse($plan->enrollments as $inscripcion)
            <tr>
                <td class="px-6 py-3 text-sm font-medium">{{ $inscripcion->student?->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->group?->name }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->start_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->end_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full {{ $inscripcion->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($inscripcion->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Sin inscripciones</td></tr>
            @endforelse
        </x-tabla>
    </div>
</div>
@endsection

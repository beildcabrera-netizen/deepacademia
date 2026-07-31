@extends('layouts.app')

@section('titulo', 'Nueva Congelación')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">❄️ Solicitar Congelación</h1>
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-blue-800"><strong>Alumno:</strong> {{ $inscripcion->student?->person?->full_name }}</p>
        <p class="text-sm text-blue-800"><strong>Plan:</strong> {{ $inscripcion->plan?->name }}</p>
        <p class="text-sm text-blue-800"><strong>Vence:</strong> {{ $inscripcion->end_date?->format('d/m/Y') }}</p>
    </div>

    <form action="{{ route('congelaciones.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        <input type="hidden" name="enrollment_id" value="{{ $inscripcion->id }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Fecha de Inicio" nombre="start_date" tipo="date" :requerido="true" />
            <x-input etiqueta="Fecha de Fin" nombre="end_date" tipo="date" :requerido="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Días Solicitados" nombre="days_requested" tipo="number" :requerido="true" />
            <x-input etiqueta="Días Aprobados" nombre="days_approved" tipo="number" :requerido="true" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Justificación / Notas <span class="text-red-500">*</span></label>
            <textarea name="notes" rows="3" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Obligatoria. En caso de congelación retroactiva, debe explicar el motivo.</p>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6">
            <p class="text-sm text-yellow-800">ℹ️ La fecha de vencimiento se extenderá automáticamente según los días aprobados.</p>
        </div>

        <div class="flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Congelación</x-boton>
            <x-boton href="{{ route('inscripciones.show', $inscripcion) }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

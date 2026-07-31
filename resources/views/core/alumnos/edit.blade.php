@extends('layouts.app')

@section('titulo', 'Editar Alumno')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Alumno: {{ $alumno->person?->full_name }}</h1>

    <form action="{{ route('alumnos.update', $alumno) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-input etiqueta="Fecha de Inscripción" nombre="enrollment_date" tipo="date" :valor="$alumno->enrollment_date?->format('Y-m-d')" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Nombre del Tutor" nombre="tutor_name" :valor="$alumno->tutor_name" />
            <x-input etiqueta="Teléfono del Tutor" nombre="tutor_phone" tipo="tel" :valor="$alumno->tutor_phone" />
        </div>

        <x-input etiqueta="Relación con el Tutor" nombre="tutor_relationship" :valor="$alumno->tutor_relationship" />

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ $alumno->is_active ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Alumno activo</span>
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('alumnos.show', $alumno) }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Nuevo Alumno')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🏊‍♂️ Registrar Alumno</h1>

    <form action="{{ route('alumnos.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-select
            etiqueta="Persona"
            nombre="person_id"
            :opciones="$personasSinAlumno->pluck('full_name', 'id')->toArray()"
            :requerido="true"
        />

        <x-input etiqueta="Fecha de Inscripción" nombre="enrollment_date" tipo="date" :valor="now()->format('Y-m-d')" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Nombre del Tutor" nombre="tutor_name" />
            <x-input etiqueta="Teléfono del Tutor" nombre="tutor_phone" tipo="tel" />
        </div>

        <x-input etiqueta="Relación con el Tutor" nombre="tutor_relationship" ayuda="Ej: Padre, Madre, Tío, etc." />

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Alumno</x-boton>
            <x-boton href="{{ route('alumnos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

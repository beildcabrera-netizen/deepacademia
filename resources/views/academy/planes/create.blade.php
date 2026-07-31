@extends('layouts.app')

@section('titulo', 'Nuevo Plan')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📋 Crear Plan de Natación</h1>

    <form action="{{ route('planes.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-input etiqueta="Nombre del Plan" nombre="name" :requerido="true" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select etiqueta="Tipo" nombre="type" :opciones="['regular' => 'Regular', 'special' => 'Especial']" :requerido="true" />
            <x-select etiqueta="Subtipo" nombre="subtype" :opciones="[
                'monthly' => 'Mensual',
                'quarterly' => 'Quimestral',
                'semester' => 'Semestral',
                'intensive' => 'Intensivo',
                'summer' => 'Verano',
                'private' => 'Privado',
                'therapeutic' => 'Terapéutico'
            ]" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Precio ($)" nombre="price" tipo="number" step="0.01" :requerido="true" />
            <x-input etiqueta="Duración (días)" nombre="duration_days" tipo="number" :requerido="true" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Plan</x-boton>
            <x-boton href="{{ route('planes.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

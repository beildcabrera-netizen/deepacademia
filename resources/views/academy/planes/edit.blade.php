@extends('layouts.app')

@section('titulo', 'Editar Plan')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Plan de Natación</h1>

    <form action="{{ route('planes.update', $plan) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-input etiqueta="Nombre del Plan" nombre="name" :valor="$plan->name" :requerido="true" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select etiqueta="Tipo" nombre="type" :valor="$plan->type" :opciones="['regular' => 'Regular', 'special' => 'Especial']" :requerido="true" />
            <x-select etiqueta="Subtipo" nombre="subtype" :valor="$plan->subtype" :opciones="[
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
            <x-input etiqueta="Precio ($)" nombre="price" tipo="number" step="0.01" :valor="$plan->price" :requerido="true" />
            <x-input etiqueta="Duración (días)" nombre="duration_days" tipo="number" :valor="$plan->duration_days" :requerido="true" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description', $plan->description) }}</textarea>
        </div>

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Plan activo</span>
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('planes.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Editar Promoción')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Promoción</h1>

    <form action="{{ route('promociones.update', $promocion) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Nombre" nombre="name" :valor="$promocion->name" :requerido="true" />
            <x-input etiqueta="Código" nombre="code" :valor="$promocion->code" :requerido="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-select etiqueta="Tipo" nombre="type" :valor="$promocion->type" :opciones="['percentage' => 'Porcentaje', 'fixed_amount' => 'Monto Fijo', 'bogo' => '2x1', 'custom' => 'Personalizado']" :requerido="true" />
            <x-input etiqueta="Valor" nombre="value" tipo="number" step="0.01" :valor="$promocion->value" />
            <x-select etiqueta="Aplica a" nombre="applies_to" :valor="$promocion->applies_to" :opciones="['enrollment' => 'Inscripción', 'plan' => 'Plan', 'product' => 'Producto']" :requerido="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Fecha Inicio" nombre="start_date" tipo="date" :valor="$promocion->start_date?->format('Y-m-d')" :requerido="true" />
            <x-input etiqueta="Fecha Fin" nombre="end_date" tipo="date" :valor="$promocion->end_date?->format('Y-m-d')" :requerido="true" />
        </div>

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $promocion->is_active ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Promoción activa</span>
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('promociones.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

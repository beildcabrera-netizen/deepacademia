@extends('layouts.app')

@section('titulo', 'Nueva Promoción')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🎁 Crear Promoción</h1>

    <form action="{{ route('promociones.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Nombre" nombre="name" :requerido="true" />
            <x-input etiqueta="Código" nombre="code" :requerido="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-select etiqueta="Tipo" nombre="type" :opciones="['percentage' => 'Porcentaje', 'fixed_amount' => 'Monto Fijo', 'bogo' => '2x1', 'custom' => 'Personalizado']" :requerido="true" />
            <x-input etiqueta="Valor" nombre="value" tipo="number" step="0.01" />
            <x-select etiqueta="Aplica a" nombre="applies_to" :opciones="['enrollment' => 'Inscripción', 'plan' => 'Plan', 'product' => 'Producto']" :requerido="true" />
        </div>

        <x-select etiqueta="Plan específico (opcional)" nombre="plan_id" :opciones="['' => 'Todos los planes'] + $planes->pluck('name', 'id')->toArray()" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Fecha Inicio" nombre="start_date" tipo="date" :requerido="true" />
            <x-input etiqueta="Fecha Fin" nombre="end_date" tipo="date" :requerido="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Límite de usos (opcional)" nombre="max_uses" tipo="number" />
            <x-select etiqueta="Condición" nombre="requires_condition" :opciones="['none' => 'Ninguna', 'bring_friend' => 'Traer amigo', 'min_months' => 'Min. meses antigüedad', 'max_months' => 'Max. meses antigüedad']" />
        </div>

        <x-input etiqueta="Valor de condición" nombre="condition_value" />

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Promoción</x-boton>
            <x-boton href="{{ route('promociones.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

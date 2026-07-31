@extends('layouts.app')

@section('titulo', 'Registrar Gasto - Academia')

@section('contenido')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💰 Registrar Gasto Operativo</h1>
    <form action="{{ route('academy.gastos.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-input etiqueta="Categoría" nombre="category" :requerido="true" ayuda="Ej: Agua, Luz, Químicos, Mantenimiento" />
        <x-input etiqueta="Descripción" nombre="description" :requerido="true" />
        <x-input etiqueta="Monto ($)" nombre="amount" tipo="number" step="0.01" :requerido="true" />
        <x-input etiqueta="Fecha del Gasto" nombre="expense_date" tipo="date" :valor="now()->format('Y-m-d')" :requerido="true" />

        <div class="flex gap-3 mt-6">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Gasto</x-boton>
            <x-boton href="{{ route('academy.gastos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

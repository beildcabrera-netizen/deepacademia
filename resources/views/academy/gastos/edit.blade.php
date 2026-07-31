@extends('layouts.app')

@section('titulo', 'Editar Gasto - Academia')

@section('contenido')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Gasto</h1>
    <form action="{{ route('academy.gastos.update', $gasto) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-input etiqueta="Categoría" nombre="category" :valor="$gasto->category" :requerido="true" />
        <x-input etiqueta="Descripción" nombre="description" :valor="$gasto->description" :requerido="true" />
        <x-input etiqueta="Monto ($)" nombre="amount" tipo="number" step="0.01" :valor="$gasto->amount" :requerido="true" />
        <x-input etiqueta="Fecha del Gasto" nombre="expense_date" tipo="date" :valor="$gasto->expense_date?->format('Y-m-d')" :requerido="true" />

        <div class="flex gap-3 mt-6">
            <x-boton tipoHtml="submit" tipo="primario">Actualizar</x-boton>
            <x-boton href="{{ route('academy.gastos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Generar Tarjeta')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🎫 Generar Nueva Tarjeta</h1>

    <form action="{{ route('tarjetas.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-select
            etiqueta="Persona"
            nombre="person_id"
            :opciones="$personasSinTarjeta->pluck('full_name', 'id')->toArray()"
            :requerido="true"
        />

        <x-select
            etiqueta="Tipo de Tarjeta"
            nombre="card_type"
            :opciones="['student' => 'Alumno', 'employee' => 'Empleado']"
            :requerido="true"
        />

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-4">
            <p class="text-sm text-yellow-800">
                <strong>Nota:</strong> El código de barras se generará automáticamente usando el CI de la persona. Si no tiene CI, se generará un código único (ACAD-XXXXXX).
            </p>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Generar e Imprimir Tarjeta</x-boton>
            <x-boton href="{{ route('tarjetas.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

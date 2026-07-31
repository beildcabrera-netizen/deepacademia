@extends('layouts.app')

@section('titulo', 'Inscripción - Paso 1')

@section('contenido')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">1</span>
                <span class="font-medium text-blue-600">Alumno</span>
            </div>
            <div class="h-1 flex-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-gray-300 text-white flex items-center justify-center text-sm font-bold">2</span>
                <span class="font-medium">Plan y Grupo</span>
            </div>
            <div class="h-1 flex-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-gray-300 text-white flex items-center justify-center text-sm font-bold">3</span>
                <span class="font-medium">Pago</span>
            </div>
            <div class="h-1 flex-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-gray-300 text-white flex items-center justify-center text-sm font-bold">4</span>
                <span class="font-medium">Confirmación</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Paso 1: Seleccionar Alumno</h2>

        <form action="{{ route('inscripciones.wizard-paso2') }}" method="GET" id="form-alumno">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Alumno</label>
                <select name="alumno_id" id="select-alumno" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Selecciona un alumno...</option>
                    @foreach($alumnos as $al)
                    <option value="{{ $al->id }}" {{ $alumno?->id == $al->id ? 'selected' : '' }}>
                        {{ $al->person?->full_name }} - CI: {{ $al->person?->ci_number }}
                    </option>
                    @endforeach
                </select>
            </div>

            @if($alumno)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <h3 class="font-semibold text-blue-800">{{ $alumno->person?->full_name }}</h3>
                <p class="text-sm text-blue-600">CI: {{ $alumno->person?->ci_number }}</p>
                <p class="text-sm text-blue-600">Tutor: {{ $alumno->tutor_name ?? 'N/A' }}</p>
            </div>
            @endif

            <div class="flex gap-3">
                <x-boton tipoHtml="submit" tipo="primario">Continuar →</x-boton>
                <x-boton href="{{ route('academy.index') }}" tipo="blanco">Cancelar</x-boton>
            </div>
        </form>
    </div>
</div>
@endsection

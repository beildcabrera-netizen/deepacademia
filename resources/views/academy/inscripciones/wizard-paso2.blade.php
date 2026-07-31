@extends('layouts.app')

@section('titulo', 'Inscripción - Paso 2')

@section('contenido')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">✓</span>
                <span class="font-medium text-green-600">Alumno</span>
            </div>
            <div class="h-1 flex-1 bg-green-500 mx-4"></div>
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">2</span>
                <span class="font-medium text-blue-600">Plan y Grupo</span>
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
        <h2 class="text-xl font-bold text-gray-800 mb-4">Paso 2: Seleccionar Plan y Grupo</h2>
        <p class="text-sm text-gray-500 mb-6">Alumno: <strong>{{ $alumno->person?->full_name }}</strong></p>

        <form action="{{ route('inscripciones.wizard-paso3') }}" method="GET">
            <input type="hidden" name="alumno_id" value="{{ $alumno->id }}">

            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-3">📋 Seleccionar Plan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($planes as $plan)
                    <label class="border rounded-lg p-4 cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                        <input type="radio" name="plan_id" value="{{ $plan->id }}" class="hidden" required onchange="actualizarPrecio({{ $plan->price }})">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $plan->name }}</p>
                                <p class="text-sm text-gray-500">{{ $plan->duration_days }} días</p>
                                <p class="text-sm text-gray-500">{{ ucfirst($plan->type) }}</p>
                            </div>
                            <p class="text-lg font-bold text-blue-600">${{ number_format($plan->price, 2) }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-3">👥 Seleccionar Grupo</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($grupos as $grupo)
                    @php
                    $ocupacion = $grupo->max_capacity > 0 ? ($grupo->activos / $grupo->max_capacity) * 100 : 0;
                    $lleno = $ocupacion >= 100;
                    @endphp
                    <label class="border rounded-lg p-4 cursor-pointer transition {{ $lleno ? 'opacity-50 cursor-not-allowed bg-gray-100' : 'hover:border-green-500 hover:bg-green-50 has-[:checked]:border-green-500 has-[:checked]:bg-green-50' }}">
                        <input type="radio" name="group_id" value="{{ $grupo->id }}" class="hidden" required {{ $lleno ? 'disabled' : '' }}>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $grupo->name }}</p>
                                <p class="text-sm text-gray-500">{{ $grupo->schedule_start?->format('H:i') }} - {{ $grupo->schedule_end?->format('H:i') }}</p>
                                <p class="text-sm text-gray-500">{{ $grupo->days_of_week }}</p>
                                <p class="text-sm text-gray-500">Prof: {{ $grupo->professor?->person?->full_name ?? 'Sin asignar' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm {{ $ocupacion >= 90 ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                    {{ $grupo->activos }}/{{ $grupo->max_capacity }}
                                </span>
                                @if($lleno)
                                <span class="block text-xs text-red-600 font-bold mt-1">SIN CUPO</span>
                                @endif
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <x-boton tipoHtml="submit" tipo="primario">Continuar →</x-boton>
                <x-boton href="{{ route('inscripciones.wizard-paso1', ['alumno_id' => $alumno->id]) }}" tipo="blanco">← Atrás</x-boton>
            </div>
        </form>
    </div>
</div>
@endsection

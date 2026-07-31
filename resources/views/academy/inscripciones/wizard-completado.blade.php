@extends('layouts.app')

@section('titulo', 'Inscripción Completada')

@section('contenido')
<div class="max-w-2xl mx-auto text-center">
    <div class="bg-white p-8 rounded-xl shadow-sm">
        <div class="text-6xl mb-4">🎉</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">¡Inscripción Completada!</h1>
        <p class="text-gray-500 mb-6">El alumno ha sido inscrito exitosamente.</p>

        <div class="bg-gray-50 rounded-lg p-6 text-left space-y-3 mb-6">
            <div class="flex justify-between">
                <span class="text-gray-600">Alumno:</span>
                <span class="font-medium">{{ $inscripcion->student?->person?->full_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Plan:</span>
                <span class="font-medium">{{ $inscripcion->plan?->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Grupo:</span>
                <span class="font-medium">{{ $inscripcion->group?->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Vencimiento:</span>
                <span class="font-medium">{{ $inscripcion->end_date?->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">Recibo:</span>
                <span class="font-mono text-blue-600">{{ $inscripcion->payments->first()?->receipt_number }}</span>
            </div>
        </div>

        <div class="flex justify-center gap-3">
            @if($inscripcion->payments->first())
            <x-boton href="{{ route('pagos.recibo', $inscripcion->payments->first()) }}" tipo="primario">🧾 Ver Recibo</x-boton>
            @endif
            @if($inscripcion->student?->person?->card)
            <x-boton href="{{ route('tarjetas.show', $inscripcion->student->person->card) }}" tipo="secundario">🎫 Ver Tarjeta</x-boton>
            @endif
            <x-boton href="{{ route('inscripciones.wizard-paso1') }}" tipo="blanco">+ Nueva Inscripción</x-boton>
        </div>
    </div>
</div>
@endsection

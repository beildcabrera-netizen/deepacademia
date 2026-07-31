@extends('layouts.app')

@section('titulo', 'Registrar Pago')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💳 Registrar Pago de Mensualidad</h1>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-blue-800 font-medium">{{ $inscripcion->student?->person?->full_name }}</p>
                <p class="text-xs text-blue-600">Plan: {{ $inscripcion->plan?->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-blue-600">Antigüedad: {{ $antiguedadMeses }} meses</p>
                <p class="text-xs text-blue-600">Vence: {{ $inscripcion->end_date?->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    @if($creditos < 0)
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-green-800">💰 Tiene un crédito a favor de <strong>${{ number_format(abs($creditos), 2) }}</strong> que se aplicará automáticamente.</p>
    </div>
    @endif

    <form action="{{ route('pagos.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        <input type="hidden" name="enrollment_id" value="{{ $inscripcion->id }}">

        <x-input etiqueta="Monto a Pagar ($)" nombre="amount" tipo="number" step="0.01" :valor="$inscripcion->plan?->price" :requerido="true" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select
                etiqueta="Método de Pago"
                nombre="payment_method"
                :opciones="['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'card' => 'Tarjeta']"
                :requerido="true"
            />
            <x-select
                etiqueta="Promoción (opcional)"
                nombre="promotion_id"
                :opciones="['' => 'Sin promoción'] + $promociones->mapWithKeys(fn($p) => [$p->id => $p->name])->toArray()"
            />
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">💾 Registrar Pago y Generar Recibo</x-boton>
            <x-boton href="{{ route('inscripciones.show', $inscripcion) }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

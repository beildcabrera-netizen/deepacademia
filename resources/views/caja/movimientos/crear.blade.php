@extends('layouts.app')

@section('titulo', 'Registrar Movimiento de Caja')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💸 Registrar Movimiento de Caja</h1>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-blue-800">
            Sesión abierta por <strong>{{ $sesionActiva->operator?->person?->full_name ?? 'N/A' }}</strong>
            · Apertura: ${{ number_format($sesionActiva->opening_amount, 2) }}
        </p>
    </div>

    <form action="{{ route('caja.movimiento.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select
                etiqueta="Módulo"
                nombre="module"
                :opciones="['academy' => 'Academia', 'store' => 'Tienda']"
                :requerido="true"
            />
            <x-select
                etiqueta="Tipo"
                nombre="type"
                :opciones="['withdrawal' => 'Retiro de efectivo', 'expense' => 'Gasto', 'adjustment' => 'Ajuste']"
                :requerido="true"
            />
        </div>

        <x-input
            etiqueta="Monto ($)"
            nombre="amount"
            tipo="number"
            step="0.01"
            min="0.01"
            :requerido="true"
        />

        <div class="mb-4">
            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Razón <span class="text-red-500">*</span></label>
            <textarea
                name="reason"
                id="reason"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >{{ old('reason') }}</textarea>
            @error('reason')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Registrar Movimiento</x-boton>
            <x-boton href="{{ route('caja.estado') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

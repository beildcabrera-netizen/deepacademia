@extends('layouts.app')

@section('titulo', 'Apertura de Caja')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💰 Apertura de Caja</h1>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />
    <x-alerta tipo="advertencia" />

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-blue-800">
            Debes abrir una sesión de caja antes de registrar pagos de academia, ventas en tienda o movimientos de efectivo.
        </p>
    </div>

    <form action="{{ route('caja.abrir') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        <input type="hidden" name="proviene_de" value="{{ $provieneDe }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input
                etiqueta="Monto de Apertura (Fondo Inicial)"
                nombre="opening_amount"
                tipo="number"
                step="0.01"
                min="0"
                :requerido="true"
            />
            <x-select
                etiqueta="Turno"
                nombre="shift"
                :opciones="['morning' => 'Mañana', 'afternoon' => 'Tarde', 'night' => 'Noche']"
                :requerido="true"
            />
        </div>

        <div class="mb-4">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notas (opcional)</label>
            <textarea
                name="notes"
                id="notes"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >{{ old('notes') }}</textarea>
            @error('notes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="exito">Abrir Caja</x-boton>
            <x-boton href="{{ $provieneDe === 'dashboard' ? route('dashboard') : route('store.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

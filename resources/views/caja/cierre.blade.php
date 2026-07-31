@extends('layouts.app')

@section('titulo', 'Cierre de Caja')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🔒 Cierre de Caja</h1>

    <x-alerta tipo="error" />
    <x-alerta tipo="advertencia" />

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-blue-800 font-medium">{{ $sesionActiva->operator?->person?->full_name ?? 'N/A' }}</p>
                <p class="text-xs text-blue-600">Abierta: {{ $sesionActiva->opened_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-blue-600">Apertura: ${{ number_format($sesionActiva->opening_amount, 2) }}</p>
                <p class="text-xs text-blue-600">Efectivo esperado: ${{ number_format($efectivoEsperado, 2) }}</p>
            </div>
        </div>
    </div>

    <form action="{{ route('caja.cerrar', $sesionActiva) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-input
            etiqueta="Monto Contado al Cierre ($)"
            nombre="closing_amount"
            tipo="number"
            step="0.01"
            min="0"
            :requerido="true"
        />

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

        @if($usuario->can_force_close_cash)
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="force" value="1" id="force" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                <span class="text-sm font-medium text-red-700">Cierre forzado (ignora la discrepancia)</span>
            </label>
            <div class="mt-3" id="bloqueForzado" style="display: none;">
                <label for="force_close_notes" class="block text-sm font-medium text-gray-700 mb-1">Motivo del cierre forzado <span class="text-red-500">*</span></label>
                <textarea
                    name="force_close_notes"
                    id="force_close_notes"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                >{{ old('force_close_notes') }}</textarea>
                @error('force_close_notes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        @endif

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="peligro">Confirmar Cierre</x-boton>
            <x-boton href="{{ route('caja.estado') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>

<script>
    const checkForzado = document.getElementById('force');
    const bloqueForzado = document.getElementById('bloqueForzado');
    if (checkForzado) {
        checkForzado.addEventListener('change', function () {
            bloqueForzado.style.display = this.checked ? 'block' : 'none';
        });
    }
</script>
@endsection

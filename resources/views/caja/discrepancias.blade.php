@extends('layouts.app')

@section('titulo', 'Discrepancias de Caja')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">⚠️ Discrepancias de Caja</h1>
        <x-boton href="{{ route('caja.historial') }}" tipo="blanco">← Historial</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    @forelse($discrepancias as $caja)
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Sesión #{{ $caja->id }}</h3>
                <p class="text-sm text-gray-500">
                    {{ $caja->operator?->person?->full_name ?? 'N/A' }} ·
                    {{ $caja->opened_at->format('d/m/Y H:i') }} — {{ $caja->closed_at?->format('d/m/Y H:i') }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Apertura: ${{ number_format($caja->opening_amount, 2) }}</p>
                <p class="text-sm text-gray-500">Contado: ${{ number_format($caja->closing_amount ?? 0, 2) }}</p>
                <p class="text-sm font-bold {{ $caja->discrepancy < 0 ? 'text-red-600' : 'text-yellow-700' }}">
                    Diferencia: ${{ number_format($caja->discrepancy, 2) }}
                </p>
            </div>
        </div>

        <form action="{{ route('caja.discrepancia.revisar', $caja) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="notes_{{ $caja->id }}" class="block text-sm font-medium text-gray-700 mb-1">
                    Nota de revisión <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="notes"
                    id="notes_{{ $caja->id }}"
                    rows="3"
                    placeholder="Explica la causa y cómo se resolvió la discrepancia"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >{{ old('notes') }}</textarea>
                @error('notes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <x-boton tipoHtml="submit" tipo="exito">Marcar como Revisada</x-boton>
        </form>
    </div>
    @empty
    <div class="bg-white p-8 rounded-xl shadow-sm text-center">
        <p class="text-gray-500">🎉 No hay discrepancias pendientes de revisión.</p>
    </div>
    @endforelse
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Tarjeta #' . $tarjeta->barcode)

@section('contenido')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white p-8 rounded-xl shadow-sm text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $tarjeta->person?->full_name }}</h1>
        <p class="text-gray-500 mb-6">{{ $tarjeta->card_type === 'student' ? 'Alumno' : 'Empleado' }}</p>

        <div class="bg-gray-100 p-6 rounded-lg inline-block mb-4">
            {!! DNS1D::getBarcodeSVG($tarjeta->barcode, 'C128', 3, 80) !!}
            <p class="text-center text-lg font-mono mt-3 tracking-widest">{{ $tarjeta->barcode }}</p>
        </div>

        <div class="flex justify-center gap-3 mt-6">
            <form action="{{ route('tarjetas.reimprimir', $tarjeta) }}" method="POST">
                @csrf
                <x-boton tipoHtml="submit" tipo="secundario">🖨️ Reimprimir</x-boton>
            </form>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700 font-medium">
                🖨️ Imprimir Página
            </button>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">Detalles de la Tarjeta</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Persona</p>
                <p class="font-medium">{{ $tarjeta->person?->full_name }}</p>
            </div>
            <div>
                <p class="text-gray-500">CI</p>
                <p class="font-medium">{{ $tarjeta->person?->ci_number ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Fecha de Impresión</p>
                <p class="font-medium">{{ $tarjeta->printed_at?->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Reimpresiones</p>
                <p class="font-medium">{{ $tarjeta->reprinted_count }}</p>
            </div>
            <div>
                <p class="text-gray-500">Estado</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $tarjeta->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $tarjeta->is_active ? 'Activa' : 'Inactiva' }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection

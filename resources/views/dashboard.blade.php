@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('contenido')
@php
    use App\Models\Core\CashSession;
    use App\Services\Core\CashService;

    $servicioCaja = new CashService();
    $sesionCajaActiva = CashSession::with('operator.person')->where('status', 'open')->first();
    $discrepanciasPendientes = $servicioCaja->obtenerDiscrepanciasPendientes();
    $cierresForzados = $servicioCaja->obtenerCierresForzados();
@endphp
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Consolidado</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Alumnos Activos</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">--</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Ventas del Día</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">--</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <h3 class="text-gray-500 text-sm font-medium">Caja Actual</h3>
            @if($sesionCajaActiva)
            <p class="text-3xl font-bold text-gray-800 mt-2">Abierta</p>
            <p class="text-xs text-gray-500 mt-1">{{ $sesionCajaActiva->operator?->person?->full_name }}</p>
            @else
            <p class="text-3xl font-bold text-gray-800 mt-2">Cerrada</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">💰 Caja</h3>
            @if($sesionCajaActiva)
            <p class="text-sm text-gray-700 mb-4">
                Sesión <strong>#{{ $sesionCajaActiva->id }}</strong> abierta por
                {{ $sesionCajaActiva->operator?->person?->full_name ?? 'N/A' }}.
            </p>
            <div class="flex flex-wrap gap-2">
                <x-boton href="{{ route('caja.estado') }}" tipo="primario">Ver Estado</x-boton>
                <x-boton href="{{ route('caja.cierre', $sesionCajaActiva) }}" tipo="peligro">Cerrar Caja</x-boton>
                <x-boton href="{{ route('caja.detalle', $sesionCajaActiva) }}" tipo="blanco">Detalle</x-boton>
            </div>
            @else
            <p class="text-sm text-gray-700 mb-4">No hay una sesión de caja abierta.</p>
            <x-boton href="{{ route('caja.apertura') }}" tipo="exito">Abrir Caja</x-boton>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">⚠️ Discrepancias Pendientes</h3>
            @if(auth()->user()->esAdmin() && $discrepanciasPendientes->count() > 0)
            <p class="text-3xl font-bold text-yellow-600 mb-4">{{ $discrepanciasPendientes->count() }}</p>
            <x-boton href="{{ route('caja.discrepancias') }}" tipo="purple">Revisar Discrepancias</x-boton>
            @else
            <p class="text-sm text-gray-500">Sin discrepancias pendientes de revisión.</p>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">🔒 Cierres Forzados Recientes</h3>
            @forelse($cierresForzados as $cierre)
            <div class="flex justify-between items-center border-b border-gray-100 py-2 last:border-0">
                <div>
                    <p class="text-sm text-gray-800 font-medium">Sesión #{{ $cierre->id }}</p>
                    <p class="text-xs text-gray-500">{{ $cierre->closed_at?->format('d/m/Y H:i') }}</p>
                </div>
                <span class="text-xs text-red-600">${{ number_format($cierre->discrepancy ?? 0, 2) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-500">Sin cierres forzados recientes.</p>
            @endforelse
            @if($cierresForzados->isNotEmpty())
            <div class="mt-3">
                <x-boton href="{{ route('caja.historial', ['filtro' => 'forzados']) }}" tipo="blanco">Ver todos</x-boton>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Módulos del Sistema</h2>
        <div class="flex gap-4">
            <a href="{{ route('academy.index') }}"
                class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 p-4 rounded-lg text-center font-medium transition">
                Academia de Natación
            </a>
            <a href="{{ route('store.index') }}"
                class="flex-1 bg-green-50 hover:bg-green-100 text-green-700 p-4 rounded-lg text-center font-medium transition">
                Tienda (POS)
            </a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Historial de Caja')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📒 Historial de Caja</h1>
        <div class="flex gap-3">
            @if(auth()->user()->esAdmin() && $totalDiscrepancias > 0)
            <x-boton href="{{ route('caja.discrepancias') }}" tipo="purple">
                ⚠ Discrepancias ({{ $totalDiscrepancias }})
            </x-boton>
            @endif
            <x-boton href="{{ route('caja.apertura') }}" tipo="exito">+ Abrir Caja</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />
    <x-alerta tipo="info" />

    <div class="bg-white p-4 rounded-xl shadow-sm flex flex-wrap items-center gap-4">
        <form method="GET" action="{{ route('caja.historial') }}" class="flex items-center gap-3">
            <input
                type="date"
                name="fecha"
                value="{{ request('fecha') }}"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"
            >
            @if(request('filtro') === 'forzados')
            <input type="hidden" name="filtro" value="forzados">
            @endif
            <x-boton tipoHtml="submit" tipo="secundario">Filtrar por Fecha</x-boton>
            @if(request('fecha'))
            <a href="{{ route('caja.historial') }}" class="text-sm text-gray-500 hover:text-gray-700">Limpiar</a>
            @endif
        </form>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('caja.historial', ['filtro' => 'forzados']) }}"
                class="px-3 py-2 text-sm rounded-lg border {{ request('filtro') === 'forzados' ? 'bg-red-50 border-red-300 text-red-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50' }}">
                🔒 Cierres Forzados
            </a>
        </div>
    </div>

    <x-tabla :cabeceras="['Sesión', 'Operador', 'Apertura', 'Cierre', 'Apertura $', 'Cierre $', 'Esperado', 'Diferencia', 'Estado', 'Acciones']">
        @forelse($sesiones as $sesion)
        @php
            $esperado = (float) $sesion->opening_amount
                + (float) $sesion->academyPayments->sum('amount')
                + (float) $sesion->storeSales->sum('total')
                - (float) $sesion->movements->whereIn('type', ['withdrawal', 'expense'])->sum('amount');
        @endphp
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $sesion->id }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $sesion->operator?->person?->full_name ?? 'N/A' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sesion->opened_at->format('d/m/Y H:i') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sesion->closed_at?->format('d/m/Y H:i') ?? '—' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($sesion->opening_amount, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $sesion->closing_amount !== null ? '$' . number_format($sesion->closing_amount, 2) : '—' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($esperado, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($sesion->discrepancy !== null && abs($sesion->discrepancy) > 0.01)
                    @if($sesion->discrepancy_pending_review)
                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">${{ number_format($sesion->discrepancy, 2) }} (pendiente)</span>
                    @else
                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">${{ number_format($sesion->discrepancy, 2) }}</span>
                    @endif
                @else
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Cero</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($sesion->status === 'open')
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Abierta</span>
                @elseif($sesion->force_closed_by)
                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cerrada (forzada)</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Cerrada</span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('caja.detalle', $sesion) }}" class="text-blue-600 hover:text-blue-900">Ver Detalle</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="px-6 py-8 text-center text-gray-500">No hay sesiones de caja registradas</td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">
        {{ $sesiones->links() }}
    </div>
</div>
@endsection

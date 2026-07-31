@extends('layouts.app')

@section('titulo', 'Detalle de Sesión de Caja')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🔍 Detalle de Sesión #{{ $sesion->id }}</h1>
        <x-boton href="{{ route('caja.historial') }}" tipo="blanco">← Historial</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />
    <x-alerta tipo="advertencia" />

    @if($sesion->force_closed_by)
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <p class="text-sm text-red-800">
            🔒 Cierre forzado por <strong>{{ $sesion->forceClosedBy?->person?->full_name ?? 'N/A' }}</strong>.
            Motivo: {{ $sesion->force_close_notes ?? 'Sin detalle.' }}
        </p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Operador</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">{{ $sesion->operator?->person?->full_name ?? 'N/A' }}</p>
            <p class="text-xs text-gray-500 mt-1">
                Turno: @switch($sesion->shift)
                    @case('morning') Mañana @break
                    @case('afternoon') Tarde @break
                    @case('night') Noche @break
                @endswitch
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Apertura</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">${{ number_format($sesion->opening_amount, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $sesion->opened_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <h3 class="text-gray-500 text-sm font-medium">Cierre</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">{{ $sesion->closing_amount !== null ? '$' . number_format($sesion->closing_amount, 2) : '—' }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $sesion->closed_at?->format('d/m/Y H:i') ?? '—' }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm {{ $sesion->discrepancy !== null && abs($sesion->discrepancy) > 0.01 ? 'border-l-4 border-red-500' : 'border-l-4 border-green-500' }}">
            <h3 class="text-gray-500 text-sm font-medium">Discrepancia</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">
                {{ $sesion->discrepancy !== null ? '$' . number_format($sesion->discrepancy, 2) : '—' }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Esperado: ${{ number_format($efectivoEsperado, 2) }}</p>
            @if($sesion->discrepancy_pending_review)
            <span class="inline-block mt-2 px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pendiente de revisión</span>
            @elseif($sesion->discrepancy_reviewed)
            <span class="inline-block mt-2 px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Revisada</span>
            @endif
        </div>
    </div>

    @if($sesion->discrepancy_notes)
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Nota de revisión</h3>
        <p class="text-sm text-gray-600">{{ $sesion->discrepancy_notes }}</p>
    </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Movimientos de Efectivo</h2>
        <x-tabla :cabeceras="['Fecha', 'Módulo', 'Tipo', 'Razón', 'Registró', 'Monto']">
            @forelse($sesion->movements as $movimiento)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    @switch($movimiento->module)
                        @case('academy') Academia @break
                        @case('store') Tienda @break
                        @default General
                    @endswitch
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @switch($movimiento->type)
                        @case('withdrawal') <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Retiro</span> @break
                        @case('expense') <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-700">Gasto</span> @break
                        @default <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Ajuste</span>
                    @endswitch
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $movimiento->reason }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $movimiento->user?->person?->full_name ?? 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">${{ number_format($movimiento->amount, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Sin movimientos</td>
            </tr>
            @endforelse
        </x-tabla>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Pagos de Academia</h2>
            <x-tabla :cabeceras="['Recibo', 'Alumno', 'Plan', 'Método', 'Monto']">
                @forelse($sesion->academyPayments as $pago)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $pago->receipt_number }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $pago->student?->person?->full_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $pago->enrollment?->plan?->name ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            @switch($pago->payment_method)
                                @case('cash') Efectivo @break
                                @case('transfer') Transferencia @break
                                @case('card') Tarjeta @break
                                @default {{ $pago->payment_method }}
                            @endswitch
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">${{ number_format($pago->amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Sin pagos en esta sesión</td>
                </tr>
                @endforelse
            </x-tabla>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Ventas de Tienda</h2>
            <x-tabla :cabeceras="['Ticket', 'Productos', 'Método', 'Total']">
                @forelse($sesion->storeSales as $venta)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        <a href="{{ route('ventas.ticket', $venta) }}" class="text-blue-600 hover:text-blue-900">{{ $venta->ticket_number }}</a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $venta->items->sum('quantity') }} ítems</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            @switch($venta->payment_method)
                                @case('cash') Efectivo @break
                                @case('transfer') Transferencia @break
                                @case('card') Tarjeta @break
                                @case('mixed') Mixto @break
                                @default {{ $venta->payment_method }}
                            @endswitch
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">${{ number_format($venta->total, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Sin ventas en esta sesión</td>
                </tr>
                @endforelse
            </x-tabla>
        </div>
    </div>
</div>
@endsection

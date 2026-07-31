@extends('layouts.app')

@section('titulo', 'Estado de Caja')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💼 Estado de Caja</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('caja.movimiento.crear') }}" tipo="primario">+ Movimiento</x-boton>
            <x-boton href="{{ route('caja.cierre', $sesionActiva) }}" tipo="peligro">Cerrar Caja</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />
    <x-alerta tipo="info" />

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Operador</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">{{ $sesionActiva->operator?->person?->full_name ?? 'N/A' }}</p>
            <p class="text-xs text-gray-500 mt-1">
                Turno: @switch($sesionActiva->shift)
                    @case('morning') Mañana @break
                    @case('afternoon') Tarde @break
                    @case('night') Noche @break
                @endswitch
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Apertura</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">${{ number_format($sesionActiva->opening_amount, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $sesionActiva->opened_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <h3 class="text-gray-500 text-sm font-medium">Efectivo Esperado</h3>
            <p class="text-xl font-bold text-gray-800 mt-2">${{ number_format($efectivoEsperado, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">
                {{ $sesionActiva->academyPayments->count() }} pagos · {{ $sesionActiva->storeSales->count() }} ventas
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500">
            <h3 class="text-gray-500 text-sm font-medium">Estado</h3>
            <span class="inline-block mt-2 px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">● Abierta</span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Movimientos de Efectivo</h2>
        <x-tabla :cabeceras="['Fecha', 'Módulo', 'Tipo', 'Razón', 'Registró', 'Monto']">
            @forelse($sesionActiva->movements as $movimiento)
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
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                    ${{ number_format($movimiento->amount, 2) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Sin movimientos registrados</td>
            </tr>
            @endforelse
        </x-tabla>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Pagos de Academia</h2>
            <x-tabla :cabeceras="['Recibo', 'Alumno', 'Método', 'Monto']">
                @forelse($sesionActiva->academyPayments as $pago)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $pago->receipt_number }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $pago->student?->person?->full_name ?? 'N/A' }}</td>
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
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Sin pagos en esta sesión</td>
                </tr>
                @endforelse
            </x-tabla>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Ventas de Tienda</h2>
            <x-tabla :cabeceras="['Ticket', 'Método', 'Total']">
                @forelse($sesionActiva->storeSales as $venta)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        <a href="{{ route('ventas.ticket', $venta) }}" class="text-blue-600 hover:text-blue-900">{{ $venta->ticket_number }}</a>
                    </td>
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
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">Sin ventas en esta sesión</td>
                </tr>
                @endforelse
            </x-tabla>
        </div>
    </div>
</div>
@endsection

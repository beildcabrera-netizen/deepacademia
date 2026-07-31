@extends('layouts.app')

@section('titulo', 'Liquidación de Personal')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💰 Liquidación de Personal</h1>
        <x-boton href="{{ route('payroll.create') }}" tipo="primario">+ Registrar Pago</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Empleado</label>
            <select name="empleado_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos los empleados</option>
                @foreach($empleados as $emp)
                    <option value="{{ $emp->id }}" {{ $empleadoId == $emp->id ? 'selected' : '' }}>
                        {{ $emp->person?->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
        @if($empleadoId)
            <x-boton href="{{ route('payroll.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Empleado', 'Período', 'Horas Pagables', 'Monto Sugerido', 'Pagado', 'Fecha Pago', 'Acciones']">
        @forelse($registros as $reg)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-medium">{{ $reg->employee?->person?->full_name }}</td>
                <td class="px-6 py-4 text-sm">{{ $reg->period_description }}</td>
                <td class="px-6 py-4 text-sm font-mono">{{ number_format($reg->hours_payable, 2) }}</td>
                <td class="px-6 py-4 text-sm font-mono text-gray-500">${{ number_format($reg->suggested_amount ?? 0, 2) }}</td>
                <td class="px-6 py-4 text-sm font-mono font-bold text-green-700">${{ number_format($reg->amount_paid, 2) }}</td>
                <td class="px-6 py-4 text-sm">{{ $reg->paid_at?->format('d/m/Y') }}</td>
                <td class="px-6 py-4 text-sm font-medium">
                    <a href="{{ route('payroll.show', $reg) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No hay registros de pago</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $registros->links() }}</div>
</div>
@endsection

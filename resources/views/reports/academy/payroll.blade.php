@extends('layouts.app')

@section('titulo', 'Reporte de Nómina')

@section('contenido')
@php $totalPagar = $registros->sum('amount_paid'); @endphp
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Nómina / Comisiones de Empleados</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.payroll', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.payroll', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 items-end bg-white p-4 rounded-xl shadow-sm">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Empleado</label>
            <select name="empleado_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($empleados as $empleado)
                    <option value="{{ $empleado->id }}" {{ $empleadoId == $empleado->id ? 'selected' : '' }}>{{ $empleado->person?->full_name }}</option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <div class="bg-white p-4 rounded-xl shadow-sm">
        <p class="text-sm text-gray-600">Total a pagar: <strong>${{ number_format($totalPagar, 2) }}</strong></p>
    </div>

    <x-tabla :cabeceras="['Empleado', 'Período', 'Horas Registradas', 'Horas Esperadas', 'Horas Pagables', 'Monto Pagado']">
        @forelse($registros as $registro)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-medium">{{ $registro->employee?->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $registro->period_description }}</td>
                <td class="px-6 py-3 text-sm font-mono">{{ $registro->hours_registered }}</td>
                <td class="px-6 py-3 text-sm font-mono">{{ $registro->hours_expected }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">{{ $registro->hours_payable }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">${{ number_format($registro->amount_paid, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

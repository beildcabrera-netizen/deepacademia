@extends('layouts.app')

@section('titulo', 'Historial de Asistencia')

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $empleado->person?->full_name ?? 'Empleado' }}</h1>
                <p class="text-gray-500">CI: {{ $empleado->person?->ci_number }}</p>
                <p class="text-gray-500">Rol: {{ $empleado->role?->name ?? 'N/A' }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Total Horas Pagables</p>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($totalHoras, 2) }} h</p>
            </div>
        </div>
        <div class="mt-4">
            <x-boton href="{{ route('empleados.show', $empleado) }}" tipo="blanco">← Ficha del Empleado</x-boton>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📅 Registro de Asistencias</h2>
        <x-tabla :cabeceras="['Fecha', 'Entrada', 'Salida', 'Estado', 'Horas Reales', 'Horas Pagables']">
            @forelse($asistencias as $asistencia)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asistencia->date->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $asistencia->entry_time }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $asistencia->exit_time ?? '--:--' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $asistencia->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $asistencia->status === 'inside' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $asistencia->status === 'paused' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $asistencia->status === 'auto_closed' ? 'bg-red-100 text-red-800' : '' }}">
                        @switch($asistencia->status)
                            @case('inside') Dentro @break
                            @case('completed') Completada @break
                            @case('paused') En Pausa @break
                            @case('auto_closed') Auto-Cerrada @break
                            @default {{ $asistencia->status }}
                        @endswitch
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-800">{{ number_format($asistencia->raw_hours ?? 0, 2) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-bold text-gray-900">{{ number_format($asistencia->payable_hours ?? 0, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Sin registros</td>
            </tr>
            @endforelse
        </x-tabla>
        <div class="mt-4">{{ $asistencias->links() }}</div>
    </div>
</div>
@endsection

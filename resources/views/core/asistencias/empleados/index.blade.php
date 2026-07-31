@extends('layouts.app')

@section('titulo', 'Asistencia de Personal')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">👥 Asistencia de Personal</h1>
        <x-boton href="{{ route('asistencias.empleados.manual') }}" tipo="primario">+ Registro Manual</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" action="{{ route('asistencias.empleados.index') }}" class="bg-white p-4 rounded-xl shadow-sm flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha</label>
            <input type="date" name="fecha" value="{{ $fecha }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Empleado</label>
            <select name="empleado_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($empleados as $emp)
                    <option value="{{ $emp->id }}" {{ (string) $empleadoId == $emp->id ? 'selected' : '' }}>
                        {{ $emp->person?->full_name ?? 'Empleado #' . $emp->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
        @if($fecha || $empleadoId)
            <x-boton href="{{ route('asistencias.empleados.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Empleado', 'Fecha', 'Entrada', 'Salida', 'Estado', 'Horas', 'Método']">
        @forelse($asistencias as $asistencia)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $asistencia->employee?->person?->full_name ?? 'N/A' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asistencia->date->format('d/m/Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $asistencia->entry_time }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $asistencia->exit_time ?? '--:--' }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $asistencia->status === 'inside' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $asistencia->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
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
            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-800">{{ number_format($asistencia->payable_hours ?? 0, 2) }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full {{ $asistencia->entry_method === 'barcode' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $asistencia->entry_method === 'barcode' ? 'Lector' : 'Manual' }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-6 py-8 text-center text-gray-500">No hay registros de asistencia</td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $asistencias->links() }}</div>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Reporte de Asistencia')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Asistencia por Grupo</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.asistencia', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.asistencia', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.academy.asistencia', ['export' => 'pdf'] + request()->except(['export'])) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 items-end bg-white p-4 rounded-xl shadow-sm">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Grupo</label>
            <select name="grupo_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($grupos as $grupo)
                    <option value="{{ $grupo->id }}" {{ $grupoId == $grupo->id ? 'selected' : '' }}>{{ $grupo->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Fin</label>
            <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="border rounded-lg px-3 py-2">
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <div class="bg-white p-4 rounded-xl shadow-sm">
        <p class="text-sm text-gray-600">Asistencias registradas en el período: <strong>{{ $asistencias->count() }}</strong></p>
    </div>

    <x-tabla :cabeceras="['Fecha', 'Alumno', 'Grupo', 'Hora']">
        @forelse($asistencias as $asistencia)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm">{{ $asistencia->date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm font-medium">{{ $asistencia->student?->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->group?->name }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->entry_time }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

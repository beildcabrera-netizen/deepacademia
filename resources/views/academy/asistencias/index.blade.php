@extends('layouts.app')

@section('titulo', 'Asistencia Diaria')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">✅ Asistencia Diaria</h1>
        <div class="flex gap-2">
            <form action="{{ route('asistencias.cierre-masivo') }}" method="POST" onsubmit="return confirm('¿Registrar cierre masivo de instalaciones?')">
                @csrf
                <input type="hidden" name="fecha" value="{{ $fecha }}">
                <x-boton tipoHtml="submit" tipo="peligro">🔒 Cierre Masivo</x-boton>
            </form>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha</label>
            <input type="date" name="fecha" value="{{ $fecha }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Grupo</label>
            <select name="grupo_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($grupos as $g)
                <option value="{{ $g->id }}" {{ $grupoId == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <x-tabla :cabeceras="['Alumno', 'Grupo', 'Hora Entrada', 'Método', 'Puntual', 'Acciones']">
        @forelse($asistencias as $asistencia)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ $asistencia->student?->person?->full_name }}</div>
            </td>
            <td class="px-6 py-4 text-sm">{{ $asistencia->group?->name }}</td>
            <td class="px-6 py-4 text-sm">{{ $asistencia->entry_time }}</td>
            <td class="px-6 py-4 text-sm">
                <span class="px-2 py-1 text-xs rounded-full {{ $asistencia->entry_method === 'barcode' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $asistencia->entry_method === 'barcode' ? 'Lector' : 'Manual' }}
                </span>
            </td>
            <td class="px-6 py-4 text-sm">
                @if($asistencia->is_within_window && $asistencia->minutes_late === 0)
                <span class="text-green-600">✓ A tiempo</span>
                @elseif($asistencia->is_within_window)
                <span class="text-yellow-600">{{ $asistencia->minutes_late }} min tarde</span>
                @else
                <span class="text-red-600">Fuera de horario</span>
                @endif
            </td>
            <td class="px-6 py-4 text-sm">
                <a href="{{ route('asistencias.por-alumno', $asistencia->student) }}" class="text-blue-600 hover:text-blue-900">Historial</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay asistencias registradas</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $asistencias->links() }}</div>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Historial de Asistencia')

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h1 class="text-2xl font-bold text-gray-800">{{ $alumno->person?->full_name }}</h1>
        <p class="text-gray-500">CI: {{ $alumno->person?->ci_number }}</p>
        <div class="grid grid-cols-3 gap-4 mt-4">
            <div class="bg-blue-50 rounded-lg p-3 text-center">
                <p class="text-2xl font-bold text-blue-600">{{ $totalAsistencias }}</p>
                <p class="text-xs text-blue-800 uppercase">Total Asistencias</p>
            </div>
            <div class="bg-green-50 rounded-lg p-3 text-center">
                <p class="text-2xl font-bold text-green-600">{{ $asistenciasPuntuales }}</p>
                <p class="text-xs text-green-800 uppercase">A Tiempo</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-3 text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ $totalAsistencias - $asistenciasPuntuales }}</p>
                <p class="text-xs text-yellow-800 uppercase">Con Retraso</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📅 Registro de Asistencias</h2>
        <x-tabla :cabeceras="['Fecha', 'Grupo', 'Entrada', 'Puntualidad', 'Método']">
            @forelse($asistencias as $asistencia)
            <tr>
                <td class="px-6 py-3 text-sm">{{ $asistencia->date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->group?->name }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->entry_time }}</td>
                <td class="px-6 py-3 text-sm">
                    @if($asistencia->is_within_window && $asistencia->minutes_late === 0)
                    <span class="text-green-600">✓ A tiempo</span>
                    @elseif($asistencia->minutes_late > 0)
                    <span class="text-yellow-600">{{ $asistencia->minutes_late }} min tarde</span>
                    @else
                    <span class="text-red-600">Fuera de horario</span>
                    @endif
                </td>
                <td class="px-6 py-3 text-sm">{{ ucfirst($asistencia->entry_method) }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Sin registros</td></tr>
            @endforelse
        </x-tabla>
        <div class="mt-4">{{ $asistencias->links() }}</div>
    </div>

</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Reporte de Alumnos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Alumnos Activos / Inactivos</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.alumnos', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.alumnos', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.academy.alumnos', ['export' => 'pdf'] + request()->except(['export'])) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
        </div>
    </div>

    <form method="GET" class="flex gap-2 items-end bg-white p-4 rounded-xl shadow-sm">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Estado</label>
            <select name="estado" class="border rounded-lg px-3 py-2" onchange="this.form.submit()">
                <option value="activos" {{ $estado === 'activos' ? 'selected' : '' }}>Activos</option>
                <option value="inactivos" {{ $estado === 'inactivos' ? 'selected' : '' }}>Inactivos</option>
            </select>
        </div>
    </form>

    <div class="bg-white p-4 rounded-xl shadow-sm">
        <p class="text-sm text-gray-600">Total <strong>{{ $estado }}</strong>: {{ $alumnos->count() }}</p>
    </div>

    <x-tabla :cabeceras="['Nombre', 'CI', 'Teléfono', 'Tutor', 'Grupo', 'Estado']">
        @forelse($alumnos as $alumno)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-medium">{{ $alumno->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $alumno->person?->ci_number }}</td>
                <td class="px-6 py-3 text-sm">{{ $alumno->person?->phone ?? $alumno->person?->whatsapp_phone }}</td>
                <td class="px-6 py-3 text-sm">{{ $alumno->tutor_name ?? '—' }}</td>
                <td class="px-6 py-3 text-sm">{{ $alumno->enrollments->first()?->group?->name ?? 'Sin grupo' }}</td>
                <td class="px-6 py-3 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $alumno->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $alumno->is_active ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

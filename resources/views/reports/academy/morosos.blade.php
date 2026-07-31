@extends('layouts.app')

@section('titulo', 'Reporte de Morosos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Alumnos Morosos</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.morosos', ['export' => 'csv']) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.morosos', ['export' => 'excel']) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.academy.morosos', ['export' => 'pdf']) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
        </div>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm">
        <p class="text-sm text-gray-600">Alumnos con pagos vencidos: <strong>{{ $morosos->count() }}</strong></p>
    </div>

    <x-tabla :cabeceras="['Alumno', 'Plan', 'Grupo', 'Días Mora', 'Monto Adeudado']">
        @forelse($morosos as $moroso)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-medium">{{ $moroso['student'] }}</td>
                <td class="px-6 py-3 text-sm">{{ $moroso['plan'] }}</td>
                <td class="px-6 py-3 text-sm">{{ $moroso['group'] }}</td>
                <td class="px-6 py-3 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">{{ $moroso['dias_mora'] }}</span>
                </td>
                <td class="px-6 py-3 text-sm font-mono">${{ number_format($moroso['monto'], 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay morosos</td></tr>
        @endforelse
    </x-tabla>
</div>
@endsection

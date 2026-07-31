@extends('layouts.app')

@section('titulo', 'Ocupación de Grupos')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Ocupación de Grupos</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.ocupacion', ['export' => 'csv']) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.ocupacion', ['export' => 'excel']) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($grupos as $grupo)
            <div class="bg-white p-4 rounded-xl shadow-sm">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $grupo['name'] }}</h3>
                        <p class="text-xs text-gray-500">{{ $grupo['profesor'] }}</p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $grupo['ocupacion'] >= 100 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $grupo['ocupacion'] }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $grupo['ocupacion'] >= 100 ? 'bg-red-500' : 'bg-green-500' }}" style="width: {{ min($grupo['ocupacion'], 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ $grupo['inscritos'] }} / {{ $grupo['capacidad'] }} estudiantes</p>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No hay grupos</p>
        @endforelse
    </div>
</div>
@endsection

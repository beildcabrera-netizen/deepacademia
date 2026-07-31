@extends('layouts.app')

@section('titulo', 'Reporte de Ingresos - Academia')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Ingresos por Período</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.academy.ingresos', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.academy.ingresos', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.academy.ingresos', ['export' => 'pdf'] + request()->except(['export'])) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 items-end bg-white p-4 rounded-xl shadow-sm">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Fecha Fin</label>
            <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Plan</label>
            <select name="plan_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($planes as $plan)
                    <option value="{{ $plan->id }}" {{ $planId == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Grupo</label>
            <select name="grupo_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($grupos as $grupo)
                    <option value="{{ $grupo->id }}" {{ $grupoId == $grupo->id ? 'selected' : '' }}>{{ $grupo->name }}</option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
            <p class="text-xs text-gray-500 uppercase">Total Ingresos</p>
            <p class="text-2xl font-bold text-blue-600">${{ number_format($totalIngresos, 2) }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <p class="text-xs text-gray-500 uppercase">Total Descuentos</p>
            <p class="text-2xl font-bold text-yellow-600">${{ number_format($totalDescuentos, 2) }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
            <p class="text-xs text-gray-500 uppercase">N° de Pagos</p>
            <p class="text-2xl font-bold text-green-600">{{ $pagos->count() }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <canvas id="chartIngresos" height="100"></canvas>
    </div>

    <x-tabla :cabeceras="['Fecha', 'Alumno', 'Plan', 'Monto', 'Promoción', 'Método']">
        @forelse($pagos as $pago)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm">{{ $pago->created_at?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->student?->person?->full_name }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->enrollment?->plan?->name }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">${{ number_format($pago->amount, 2) }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->promotion?->name ?? 'Sin promoción' }}</td>
                <td class="px-6 py-3 text-sm">{{ ucfirst($pago->payment_method ?? '') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartIngresos').getContext('2d');
    const data = @json($dataChart);
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(data),
            datasets: [{
                label: 'Ingresos ($)',
                data: Object.values(data),
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
@endsection

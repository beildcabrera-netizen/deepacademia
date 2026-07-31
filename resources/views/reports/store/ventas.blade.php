@extends('layouts.app')

@section('titulo', 'Reporte de Ventas - Tienda')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📊 Ventas por Período</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.store.ventas', ['export' => 'csv'] + request()->except(['export'])) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">📥 CSV</a>
            <a href="{{ route('reports.store.ventas', ['export' => 'excel'] + request()->except(['export'])) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">📥 Excel</a>
            <a href="{{ route('reports.store.ventas', ['export' => 'pdf'] + request()->except(['export'])) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">📄 PDF</a>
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
            <label class="block text-xs text-gray-500 mb-1">Categoría</label>
            <select name="categoria_id" class="border rounded-lg px-3 py-2">
                <option value="">Todas</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ $categoriaId == $categoria->id ? 'selected' : '' }}>{{ $categoria->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Producto</label>
            <select name="producto_id" class="border rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" {{ $productoId == $producto->id ? 'selected' : '' }}>{{ $producto->name }}</option>
                @endforeach
            </select>
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
            <p class="text-xs text-gray-500 uppercase">Total Ventas</p>
            <p class="text-2xl font-bold text-blue-600">${{ number_format($totalVentas, 2) }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <p class="text-xs text-gray-500 uppercase">Total Descuentos</p>
            <p class="text-2xl font-bold text-yellow-600">${{ number_format($totalDescuentos, 2) }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
            <p class="text-xs text-gray-500 uppercase">N° de Ventas</p>
            <p class="text-2xl font-bold text-green-600">{{ $ventas->count() }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <canvas id="chartVentas" height="100"></canvas>
    </div>

    <x-tabla :cabeceras="['Ticket', 'Fecha', 'Método', 'Descuento', 'Total']">
        @forelse($ventas as $venta)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-mono">{{ $venta->ticket_number }}</td>
                <td class="px-6 py-3 text-sm">{{ $venta->created_at?->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-3 text-sm">{{ ucfirst($venta->payment_method ?? '') }}</td>
                <td class="px-6 py-3 text-sm font-mono">${{ number_format($venta->discount_amount ?? 0, 2) }}</td>
                <td class="px-6 py-3 text-sm font-mono font-bold">${{ number_format($venta->total, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay datos</td></tr>
        @endforelse
    </x-tabla>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartVentas').getContext('2d');
    const data = @json($dataChart);
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(data),
            datasets: [{
                label: 'Ventas ($)',
                data: Object.values(data),
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                tension: 0.3,
                fill: true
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

@extends('layouts.app')

@section('titulo', 'Costos Operativos - Academia')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💰 Costos Operativos - Academia</h1>
        <x-boton href="{{ route('academy.gastos.create') }}" tipo="primario">+ Registrar Gasto</x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Categoría</label>
            <select name="categoria" class="border rounded-lg px-3 py-2">
                <option value="">Todas</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat }}" {{ $categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Desde</label>
            <input type="date" name="fecha_desde" value="{{ $fechaDesde }}" class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Hasta</label>
            <input type="date" name="fecha_hasta" value="{{ $fechaHasta }}" class="border rounded-lg px-3 py-2">
        </div>
        <x-boton tipoHtml="submit" tipo="secundario">Filtrar</x-boton>
        @if($categoria || $fechaDesde || $fechaHasta)
            <x-boton href="{{ route('academy.gastos.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Categoría', 'Descripción', 'Monto', 'Fecha', 'Acciones']">
        @forelse($gastos as $gasto)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-medium">{{ $gasto->category }}</td>
                <td class="px-6 py-4 text-sm">{{ $gasto->description }}</td>
                <td class="px-6 py-4 text-sm font-mono font-bold">${{ number_format($gasto->amount, 2) }}</td>
                <td class="px-6 py-4 text-sm">{{ $gasto->expense_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-4 text-sm font-medium">
                    <a href="{{ route('academy.gastos.edit', $gasto) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                    <form action="{{ route('academy.gastos.destroy', $gasto) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este gasto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay gastos registrados</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $gastos->links() }}</div>
</div>
@endsection

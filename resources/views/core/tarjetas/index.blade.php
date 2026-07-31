@extends('layouts.app')

@section('titulo', 'Tarjetas de Acceso')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🎫 Tarjetas de Acceso</h1>
        <x-boton href="{{ route('tarjetas.create') }}" tipo="primario">
            + Generar Tarjeta
        </x-boton>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <form method="GET" class="flex gap-2">
        <input type="text" name="busqueda" value="{{ $busqueda }}"
            placeholder="Buscar por nombre o CI..."
            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <x-boton tipoHtml="submit" tipo="secundario">Buscar</x-boton>
        @if($busqueda)
        <x-boton href="{{ route('tarjetas.index') }}" tipo="blanco">Limpiar</x-boton>
        @endif
    </form>

    <x-tabla :cabeceras="['Código de Barras', 'Persona', 'CI', 'Tipo', 'Estado', 'Acciones']">
        @forelse($tarjetas as $tarjeta)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">
                {{ $tarjeta->barcode }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ $tarjeta->person?->full_name }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $tarjeta->person?->ci_number }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full {{ $tarjeta->card_type === 'student' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ $tarjeta->card_type === 'student' ? 'Alumno' : 'Empleado' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full {{ $tarjeta->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $tarjeta->is_active ? 'Activa' : 'Inactiva' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="{{ route('tarjetas.show', $tarjeta) }}" class="text-blue-600 hover:text-blue-900 mr-3">Ver</a>
                <form action="{{ route('tarjetas.reimprimir', $tarjeta) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 mr-3">Reimprimir</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay tarjetas registradas</td>
        </tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $tarjetas->links() }}</div>
</div>
@endsection

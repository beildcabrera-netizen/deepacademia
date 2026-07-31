@extends('layouts.app')

@section('titulo', 'Congelaciones')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">❄️ Congelaciones</h1>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <x-tabla :cabeceras="['Alumno', 'Inicio', 'Fin', 'Días Aprobados', 'Estado', 'Aprobado por', '']">
        @forelse($congelaciones as $congelacion)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium">{{ $congelacion->enrollment?->student?->person?->full_name }}</td>
            <td class="px-6 py-4 text-sm">{{ $congelacion->start_date?->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm">{{ $congelacion->end_date?->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm">{{ $congelacion->days_approved }}</td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 text-xs rounded-full {{ $congelacion->status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ ucfirst($congelacion->status) }}
                </span>
            </td>
            <td class="px-6 py-4 text-sm">{{ $congelacion->approvedBy?->person?->full_name }}</td>
            <td class="px-6 py-4 text-sm">
                @if($congelacion->status === 'active')
                <form action="{{ route('congelaciones.reactivar', $congelacion) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-green-600 hover:text-green-900">Reactivar</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No hay congelaciones registradas</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $congelaciones->links() }}</div>
</div>
@endsection

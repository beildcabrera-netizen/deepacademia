@extends('layouts.app')

@section('titulo', 'Promociones')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🎁 Promociones</h1>
        <x-boton href="{{ route('promociones.create') }}" tipo="primario">+ Nueva Promoción</x-boton>
    </div>

    <x-alerta tipo="exito" />

    <x-tabla :cabeceras="['Nombre', 'Código', 'Tipo', 'Valor', 'Vigencia', 'Usos', 'Estado', 'Acciones']">
        @forelse($promociones as $promo)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium">{{ $promo->name }}</td>
            <td class="px-6 py-4 text-sm font-mono">{{ $promo->code }}</td>
            <td class="px-6 py-4 text-sm">{{ $promo->type }}</td>
            <td class="px-6 py-4 text-sm">
                @if($promo->type === 'percentage')
                {{ $promo->value }}%
                @elseif($promo->type === 'fixed_amount')
                ${{ number_format($promo->value, 2) }}
                @else
                -
                @endif
            </td>
            <td class="px-6 py-4 text-sm">{{ $promo->start_date?->format('d/m') }} - {{ $promo->end_date?->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm">{{ $promo->uses_count }}{{ $promo->max_uses ? '/'.$promo->max_uses : '' }}</td>
            <td class="px-6 py-4">
                <span class="px-2 py-1 text-xs rounded-full {{ $promo->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $promo->is_active ? 'Activa' : 'Inactiva' }}
                </span>
            </td>
            <td class="px-6 py-4 text-sm font-medium">
                <a href="{{ route('promociones.edit', $promo) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="px-6 py-8 text-center text-gray-500">No hay promociones</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $promociones->links() }}</div>
</div>
@endsection

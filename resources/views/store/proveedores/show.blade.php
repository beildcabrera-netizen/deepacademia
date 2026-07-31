@extends('layouts.app')

@section('titulo', $proveedor->name)

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🚚 {{ $proveedor->name }}</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('proveedores.edit', $proveedor) }}" tipo="secundario">Editar</x-boton>
            <x-boton href="{{ route('ordenes.create') }}" tipo="primario">+ Nueva Orden</x-boton>
            <x-boton href="{{ route('proveedores.index') }}" tipo="blanco">Volver</x-boton>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border p-6 md:col-span-1">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Nombre</dt>
                    <dd class="font-medium">{{ $proveedor->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Contacto</dt>
                    <dd>{{ $proveedor->contact_name ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Teléfono</dt>
                    <dd>{{ $proveedor->phone ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Email</dt>
                    <dd>{{ $proveedor->email ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Dirección</dt>
                    <dd class="text-right max-w-xs">{{ $proveedor->address ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Estado</dt>
                    <dd>
                        @if($proveedor->is_active)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activo</span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactivo</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border">
            <div class="px-6 py-4 border-b">
                <h2 class="font-semibold text-gray-800">Órdenes de Compra</h2>
            </div>
            <x-tabla :cabeceras="['N°', 'Fecha', 'Total', 'Estado', 'Acciones']">
                @forelse($proveedor->purchaseOrders as $orden)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $orden->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $orden->order_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($orden->total, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($orden->status === 'pending')
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                        @elseif($orden->status === 'received')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Recibida</span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelada</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('ordenes.show', $orden) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Sin órdenes de compra
                    </td>
                </tr>
                @endforelse
            </x-tabla>
        </div>
    </div>
</div>
@endsection

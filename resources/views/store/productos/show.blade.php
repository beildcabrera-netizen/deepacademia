@extends('layouts.app')

@section('titulo', $producto->name)

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📦 {{ $producto->name }}</h1>
        <div class="flex gap-3">
            <x-boton href="{{ route('productos.edit', $producto) }}" tipo="secundario">Editar</x-boton>
            <x-boton href="{{ route('productos.index') }}" tipo="blanco">Volver</x-boton>
        </div>
    </div>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border p-6 md:col-span-1">
            @if($producto->image)
            <img src="{{ asset('storage/' . $producto->image) }}" alt="{{ $producto->name }}" class="w-full h-48 object-cover rounded-lg mb-4">
            @else
            <div class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mb-4">
                Sin imagen
            </div>
            @endif
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Código</dt>
                    <dd class="font-medium">{{ $producto->code }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Categoría</dt>
                    <dd>{{ $producto->category?->name ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Precio de venta</dt>
                    <dd class="font-medium">${{ number_format($producto->sale_price, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Costo</dt>
                    <dd>${{ number_format($producto->cost, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Stock</dt>
                    <dd class="font-medium {{ $producto->stock <= $producto->min_stock ? 'text-red-600' : 'text-green-600' }}">{{ $producto->stock }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Stock mínimo</dt>
                    <dd>{{ $producto->min_stock }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Variantes</dt>
                    <dd>{{ $producto->has_variants ? 'Sí' : 'No' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Estado</dt>
                    <dd>
                        @if($producto->is_active)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activo</span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactivo</span>
                        @endif
                    </dd>
                </div>
            </dl>
            <div class="mt-4">
                <x-boton href="{{ route('inventario.ajuste') }}" tipo="primario">Ajustar Stock</x-boton>
            </div>
        </div>

        <div class="md:col-span-2 space-y-6">
            @if($producto->variants->isNotEmpty())
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="px-6 py-4 border-b">
                    <h2 class="font-semibold text-gray-800">Variantes</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variante</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($producto->variants as $variante)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $variante->variant_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $variante->sku }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($variante->price, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $variante->stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($variante->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activa</span>
                                    @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Inactiva</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border">
                <div class="px-6 py-4 border-b">
                    <h2 class="font-semibold text-gray-800">Movimientos de Inventario</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motivo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referencia</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($producto->movements as $mov)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($mov->type === 'entry')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Entrada</span>
                                    @elseif($mov->type === 'exit')
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Salida</span>
                                    @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Ajuste</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $mov->quantity }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mov->reason }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mov->reference_document ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">Sin movimientos registrados</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Editar Producto')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Editar Producto</h1>

    <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Código" nombre="code" :valor="$producto->code" :requerido="true" />
            <x-input etiqueta="Nombre" nombre="name" :valor="$producto->name" :requerido="true" />
        </div>

        <x-select etiqueta="Categoría" nombre="category_id" :opciones="$categorias->pluck('name', 'id')->all()" :valor="$producto->category_id" :requerido="true" />

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Precio de venta" nombre="sale_price" tipo="number" step="0.01" :valor="$producto->sale_price" :requerido="true" />
            <x-input etiqueta="Costo" nombre="cost" tipo="number" step="0.01" :valor="$producto->cost" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Stock" nombre="stock" tipo="number" :valor="$producto->stock" />
            <x-input etiqueta="Stock mínimo" nombre="min_stock" tipo="number" :valor="$producto->min_stock" />
        </div>

        <div class="mb-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="has_variants" value="0">
                <input type="checkbox" name="has_variants" value="1" class="rounded" @checked(old('has_variants', $producto->has_variants))>
                ¿Tiene variantes (tallas, colores)?
            </label>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Imagen</label>
            @if($producto->image)
            <img src="{{ asset('storage/' . $producto->image) }}" alt="{{ $producto->name }}" class="h-20 w-20 rounded object-cover mb-2">
            @endif
            <input type="file" name="image" id="image" accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <p class="mt-1 text-xs text-gray-500">Deja vacío para conservar la imagen actual.</p>
            @error('image')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $producto->is_active))>
                Activo
            </label>
        </div>

        @if($producto->variants->isNotEmpty())
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Variantes existentes</label>
            <div class="border rounded-lg divide-y divide-gray-200">
                @foreach($producto->variants as $variante)
                <div class="px-4 py-3 flex items-center justify-between text-sm">
                    <span class="text-gray-700">{{ $variante->variant_name }}</span>
                    <span class="text-gray-500">SKU: {{ $variante->sku }} · ${{ number_format($variante->price, 2) }} · Stock: {{ $variante->stock }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Actualizar Producto</x-boton>
            <x-boton href="{{ route('productos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

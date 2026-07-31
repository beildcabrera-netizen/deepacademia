@extends('layouts.app')

@section('titulo', 'Nuevo Producto')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Nuevo Producto</h1>

    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Código" nombre="code" :requerido="true" />
            <x-input etiqueta="Nombre" nombre="name" :requerido="true" />
        </div>

        <x-select etiqueta="Categoría" nombre="category_id" :opciones="$categorias->pluck('name', 'id')->all()" :requerido="true" />

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Precio de venta" nombre="sale_price" tipo="number" step="0.01" :requerido="true" />
            <x-input etiqueta="Costo" nombre="cost" tipo="number" step="0.01" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Stock inicial" nombre="stock" tipo="number" valor="0" />
            <x-input etiqueta="Stock mínimo" nombre="min_stock" tipo="number" valor="0" />
        </div>

        <div class="mb-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="has_variants" value="0">
                <input type="checkbox" name="has_variants" value="1" class="rounded">
                ¿Tiene variantes (tallas, colores)?
            </label>
            <p class="mt-1 text-xs text-gray-500">Las variantes se gestionan después de crear el producto.</p>
        </div>

        <x-input etiqueta="Imagen (opcional)" nombre="image" tipo="file" ayuda="JPG, PNG, WEBP. Máximo 2 MB." />

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Producto</x-boton>
            <x-boton href="{{ route('productos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

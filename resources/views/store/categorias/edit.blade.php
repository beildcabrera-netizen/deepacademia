@extends('layouts.app')

@section('titulo', 'Editar Categoría')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🏷️ Editar Categoría</h1>

    <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-input etiqueta="Nombre" nombre="name" :valor="$categoria->name" :requerido="true" />

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
            <textarea name="description" id="description" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $categoria->description) }}</textarea>
            @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $categoria->is_active))>
                Activa
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Actualizar Categoría</x-boton>
            <x-boton href="{{ route('categorias.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Editar Proveedor')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🚚 Editar Proveedor</h1>

    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-input etiqueta="Nombre" nombre="name" :valor="$proveedor->name" :requerido="true" />
        <x-input etiqueta="Persona de contacto" nombre="contact_name" :valor="$proveedor->contact_name" />

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Teléfono" nombre="phone" tipo="tel" :valor="$proveedor->phone" />
            <x-input etiqueta="Email" nombre="email" tipo="email" :valor="$proveedor->email" />
        </div>

        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
            <textarea name="address" id="address" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('address', $proveedor->address) }}</textarea>
            @error('address')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $proveedor->is_active))>
                Activo
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Actualizar Proveedor</x-boton>
            <x-boton href="{{ route('proveedores.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

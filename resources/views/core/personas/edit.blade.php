@extends('layouts.app')

@section('titulo', 'Editar Persona')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar: {{ $persona->full_name }}</h1>

    <form action="{{ route('personas.update', $persona) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Carnet de Identidad (CI)" nombre="ci_number" :valor="$persona->ci_number" :requerido="true" />
            <x-input etiqueta="Nombre" nombre="first_name" :valor="$persona->first_name" :requerido="true" />
            <x-input etiqueta="Apellido" nombre="last_name" :valor="$persona->last_name" :requerido="true" />
            <x-input etiqueta="Teléfono" nombre="phone" tipo="tel" :valor="$persona->phone" />
            <x-input etiqueta="WhatsApp" nombre="whatsapp_phone" tipo="tel" :valor="$persona->whatsapp_phone" />
            <x-input etiqueta="Fecha de Nacimiento" nombre="birth_date" tipo="date" :valor="$persona->birth_date?->format('Y-m-d')" />
        </div>

        <x-input etiqueta="Dirección" nombre="address" :valor="$persona->address" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <x-input etiqueta="Contacto de Emergencia (Nombre)" nombre="emergency_contact_name" :valor="$persona->emergency_contact_name" />
            <x-input etiqueta="Teléfono de Emergencia" nombre="emergency_contact_phone" tipo="tel" :valor="$persona->emergency_contact_phone" />
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('personas.show', $persona) }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

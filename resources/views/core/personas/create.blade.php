@extends('layouts.app')

@section('titulo', 'Nueva Persona')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">👤 Registrar Nueva Persona</h1>

    <form action="{{ route('personas.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Carnet de Identidad (CI)" nombre="ci_number" :requerido="true" />
            <x-input etiqueta="Nombre" nombre="first_name" :requerido="true" />
            <x-input etiqueta="Apellido" nombre="last_name" :requerido="true" />
            <x-input etiqueta="Teléfono" nombre="phone" tipo="tel" />
            <x-input etiqueta="WhatsApp" nombre="whatsapp_phone" tipo="tel" />
            <x-input etiqueta="Fecha de Nacimiento" nombre="birth_date" tipo="date" />
        </div>

        <x-input etiqueta="Dirección" nombre="address" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <x-input etiqueta="Contacto de Emergencia (Nombre)" nombre="emergency_contact_name" />
            <x-input etiqueta="Teléfono de Emergencia" nombre="emergency_contact_phone" tipo="tel" />
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Persona</x-boton>
            <x-boton href="{{ route('personas.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

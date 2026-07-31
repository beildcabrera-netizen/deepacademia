@extends('layouts.app')

@section('titulo', 'Módulo Academia')

@section('contenido')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">🏊‍♂️ Academia de Natación</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('planes.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-blue-500">
            <h3 class="font-semibold text-gray-800">📋 Planes</h3>
            <p class="text-sm text-gray-500 mt-1">Gestión de planes de natación</p>
        </a>
        <a href="{{ route('grupos.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-green-500">
            <h3 class="font-semibold text-gray-800">👥 Grupos</h3>
            <p class="text-sm text-gray-500 mt-1">Grupos, horarios y cupos</p>
        </a>
        <a href="{{ route('inscripciones.wizard-paso1') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-purple-500">
            <h3 class="font-semibold text-gray-800">📝 Nueva Inscripción</h3>
            <p class="text-sm text-gray-500 mt-1">Wizard de inscripción de 4 pasos</p>
        </a>
        <a href="{{ route('asistencias.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-yellow-500">
            <h3 class="font-semibold text-gray-800">✅ Asistencia</h3>
            <p class="text-sm text-gray-500 mt-1">Control de asistencia diaria</p>
        </a>
        <a href="{{ route('inscripciones.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-indigo-500">
            <h3 class="font-semibold text-gray-800">📑 Inscripciones</h3>
            <p class="text-sm text-gray-500 mt-1">Listado de inscripciones activas</p>
        </a>
        <a href="{{ route('congelaciones.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-cyan-500">
            <h3 class="font-semibold text-gray-800">❄️ Congelaciones</h3>
            <p class="text-sm text-gray-500 mt-1">Pausas por licencia médica</p>
        </a>
        <a href="{{ route('promociones.index') }}" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border-l-4 border-pink-500">
            <h3 class="font-semibold text-gray-800">🎁 Promociones</h3>
            <p class="text-sm text-gray-500 mt-1">Promociones manuales por evento</p>
        </a>
    </div>
</div>
@endsection

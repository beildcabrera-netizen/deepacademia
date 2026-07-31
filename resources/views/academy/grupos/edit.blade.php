@extends('layouts.app')

@section('titulo', 'Editar Grupo')

@section('contenido')
@php
$diasGrupo = array_map('trim', explode(',', $grupo->days_of_week ?? ''));
@endphp
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Grupo</h1>

    <form action="{{ route('grupos.update', $grupo) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm" onsubmit="prepararDias()">
        @csrf
        @method('PUT')

        <x-input etiqueta="Nombre del Grupo" nombre="name" :valor="$grupo->name" :requerido="true" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Hora de Inicio" nombre="schedule_start" tipo="time" :valor="$grupo->schedule_start?->format('H:i')" :requerido="true" />
            <x-input etiqueta="Hora de Fin" nombre="schedule_end" tipo="time" :valor="$grupo->schedule_end?->format('H:i')" :requerido="true" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Días de la Semana <span class="text-red-500">*</span></label>
            <div class="flex flex-wrap gap-3">
                @foreach(['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'] as $dia)
                <label class="flex items-center gap-1 bg-gray-50 px-3 py-2 rounded-lg cursor-pointer hover:bg-blue-50">
                    <input type="checkbox" name="days_of_week[]" value="{{ $dia }}" class="rounded text-blue-600" {{ in_array($dia, $diasGrupo) ? 'checked' : '' }}>
                    <span class="text-sm">{{ $dia }}</span>
                </label>
                @endforeach
            </div>
            <input type="hidden" name="days_of_week" id="days_of_week_input">
            @error('days_of_week')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Cupo Máximo" nombre="max_capacity" tipo="number" :valor="$grupo->max_capacity" :requerido="true" />
            <x-input etiqueta="Tolerancia (minutos)" nombre="tolerance_minutes" tipo="number" :valor="$grupo->tolerance_minutes" :requerido="true" />
        </div>

        <x-select etiqueta="Profesor Asignado" nombre="professor_id" :valor="$grupo->professor_id"
            :opciones="['' => 'Sin asignar'] + $profesores->mapWithKeys(fn($p) => [$p->id => $p->person?->full_name . ' (' . $p->role?->name . ')'])->toArray()" />

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $grupo->is_active ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Grupo activo</span>
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('grupos.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>

@push('scripts')
<script>
function prepararDias() {
    const checkboxes = document.querySelectorAll('input[name="days_of_week[]"]:checked');
    const valores = Array.from(checkboxes).map(cb => cb.value).join(',');
    document.getElementById('days_of_week_input').value = valores;
}
</script>
@endpush
@endsection

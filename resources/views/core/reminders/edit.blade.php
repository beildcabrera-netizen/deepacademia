@extends('layouts.app')

@section('titulo', 'Editar Plantilla de Recordatorio')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💬 Editar Plantilla</h1>

    <form action="{{ route('reminders.update', $reminder) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm" id="form-reminder">
        @csrf
        @method('PUT')

        <x-select
            etiqueta="Tipo"
            nombre="type"
            :opciones="[
                'birthday' => '🎂 Cumpleaños',
                'expiration' => '⏳ Vencimiento de mensualidad',
                'promotion' => '🎁 Promociones',
                'custom' => '📝 Personalizado'
            ]"
            :valor="$reminder->type"
            :requerido="true"
        />

        <x-input etiqueta="Asunto" nombre="subject" :valor="$reminder->subject" :requerido="true" />

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Mensaje (con placeholders) <span class="text-red-500">*</span></label>
            <textarea name="message_template" rows="5" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required oninput="previsualizar()">{{ old('message_template', $reminder->message_template) }}</textarea>
            <div class="mt-2 bg-gray-50 border rounded-lg p-3">
                <p class="text-xs text-gray-500 uppercase">Vista previa:</p>
                <p id="vista-previa" class="text-sm text-gray-700">Escribe el mensaje para ver la vista previa...</p>
            </div>
        </div>

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ $reminder->is_active ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Activo</span>
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Actualizar Plantilla</x-boton>
            <x-boton href="{{ route('reminders.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function previsualizar() {
        const template = document.querySelector('textarea[name="message_template"]').value;

        if (template.length === 0) {
            document.getElementById('vista-previa').textContent = 'Escribe el mensaje para ver la vista previa...';
            return;
        }

        const contexto = {
            name: 'María López',
            group: 'Intermedio',
            days_remaining: '5',
            amount: '150.00',
            age: '8',
            tutor_name: 'Carlos López',
            business_name: '{{ \App\Models\Core\Setting::obtener("nombre_negocio", "Academia de Natación") }}'
        };

        let preview = template;
        for (const [key, value] of Object.entries(contexto)) {
            preview = preview.replace(new RegExp(`\\{${key}\\}`, 'g'), value);
        }

        document.getElementById('vista-previa').textContent = preview;
    }

    document.addEventListener('DOMContentLoaded', previsualizar);
</script>
@endpush
@endsection

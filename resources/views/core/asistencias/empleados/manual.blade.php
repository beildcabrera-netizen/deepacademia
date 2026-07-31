@extends('layouts.app')

@section('titulo', 'Registro Manual de Asistencia')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✍️ Registro Manual de Asistencia</h1>

    <x-alerta tipo="error" />

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Persona</label>
            <div class="flex gap-2">
                <input type="text" id="buscador-persona" placeholder="CI, nombre o teléfono..." class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <x-boton tipo="secundario" onclick="buscarPersona()">Buscar</x-boton>
            </div>
            <div id="resultados-busqueda" class="mt-3 space-y-2"></div>
        </div>

        <form id="form-registro" action="{{ route('asistencias.empleados.registrar') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="person_id" id="person-id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input etiqueta="Fecha" nombre="fecha" tipo="date" :valor="now()->format('Y-m-d')" :requerido="true" />
                <x-input etiqueta="Hora" nombre="hora" tipo="time" :valor="now()->format('H:i')" :requerido="true" />
            </div>

            <x-select
                etiqueta="Tipo de Registro"
                nombre="tipo"
                :opciones="[
                    'entry' => 'Entrada',
                    'exit' => 'Salida',
                    'pause' => 'Pausar',
                    'resume' => 'Reanudar'
                ]"
                :requerido="true"
            />

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-4 text-sm text-yellow-800">
                ⚠️ El registro manual queda auditado con el método y el usuario que lo registró.
            </div>

            <div class="mt-6 flex gap-3">
                <x-boton tipoHtml="submit" tipo="primario">Registrar</x-boton>
                <x-boton href="{{ route('asistencias.empleados.index') }}" tipo="blanco">Cancelar</x-boton>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function buscarPersona() {
        const termino = document.getElementById('buscador-persona').value.trim();
        if (!termino) return;

        fetch('{{ route("asistencias.empleados.buscar") }}?q=' + encodeURIComponent(termino))
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('resultados-busqueda');
                container.innerHTML = '';
                if (data.length === 0) {
                    container.innerHTML = '<p class="text-gray-500 text-sm">No se encontraron empleados.</p>';
                    return;
                }
                data.forEach(persona => {
                    const div = document.createElement('div');
                    div.className = 'p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition flex justify-between items-center';
                    div.innerHTML = `
                        <div>
                            <p class="font-medium text-gray-800">${persona.first_name} ${persona.last_name}</p>
                            <p class="text-sm text-gray-500">CI: ${persona.ci_number} | Tel: ${persona.phone || 'N/A'}</p>
                        </div>
                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">${persona.employee?.role?.name || 'Empleado'}</span>
                    `;
                    div.onclick = function () {
                        document.getElementById('person-id').value = persona.id;
                        document.getElementById('form-registro').classList.remove('hidden');
                        document.getElementById('resultados-busqueda').innerHTML = `
                            <div class="p-3 bg-green-50 border border-green-200 rounded-lg text-green-700">
                                ✅ Seleccionado: ${persona.first_name} ${persona.last_name}
                            </div>
                        `;
                    };
                    container.appendChild(div);
                });
            })
            .catch(() => {
                alert('Error al buscar');
            });
    }
</script>
@endpush
@endsection

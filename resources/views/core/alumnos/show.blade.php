@extends('layouts.app')

@section('titulo', $alumno->person?->full_name ?? 'Alumno')

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $alumno->person?->full_name }}</h1>
                <p class="text-gray-500">CI: {{ $alumno->person?->ci_number }}</p>
            </div>
            <div class="flex gap-2">
                <x-boton href="{{ route('alumnos.edit', $alumno) }}" tipo="secundario">✏️ Editar</x-boton>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Inscripción</p>
                <p class="font-medium">{{ $alumno->enrollment_date?->format('d/m/Y') ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Antigüedad</p>
                <p class="font-medium">{{ $antiguedadMeses }} meses</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tutor</p>
                <p class="font-medium">{{ $alumno->tutor_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Estado</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $alumno->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $alumno->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Inscripciones --}}
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📋 Inscripciones</h2>
        @if($alumno->enrollments->count() > 0)
        <x-tabla :cabeceras="['Grupo', 'Plan', 'Inicio', 'Fin', 'Estado']">
            @foreach($alumno->enrollments as $inscripcion)
            <tr>
                <td class="px-6 py-3 text-sm font-medium">{{ $inscripcion->group?->name ?? 'N/A' }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->plan?->name ?? 'N/A' }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->start_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $inscripcion->end_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $inscripcion->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($inscripcion->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </x-tabla>
        @else
        <p class="text-sm text-gray-500">Sin inscripciones registradas.</p>
        @endif
    </div>

    {{-- Pagos --}}
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">💰 Pagos</h2>
        @php
        $pagos = $alumno->enrollments->flatMap(fn($e) => $e->payments)->sortByDesc('created_at')->take(10);
        @endphp
        @if($pagos->count() > 0)
        <x-tabla :cabeceras="['Recibo', 'Fecha', 'Método', 'Monto']">
            @foreach($pagos as $pago)
            <tr>
                <td class="px-6 py-3 text-sm font-mono">{{ $pago->receipt_number }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->created_at?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->payment_method }}</td>
                <td class="px-6 py-3 text-sm">${{ $pago->amount }}</td>
            </tr>
            @endforeach
        </x-tabla>
        @else
        <p class="text-sm text-gray-500">Sin pagos registrados.</p>
        @endif
    </div>

    {{-- Asistencias recientes --}}
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">🕐 Asistencias Recientes</h2>
        @if($alumno->attendances->count() > 0)
        <x-tabla :cabeceras="['Fecha', 'Entrada', 'Tarde', 'Estado']">
            @foreach($alumno->attendances->sortByDesc('date')->take(10) as $asistencia)
            <tr>
                <td class="px-6 py-3 text-sm">{{ $asistencia->date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->entry_time }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->minutes_late ? $asistencia->minutes_late . ' min' : 'A tiempo' }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Presente</span>
                </td>
            </tr>
            @endforeach
        </x-tabla>
        @else
        <p class="text-sm text-gray-500">Sin asistencias registradas.</p>
        @endif
    </div>

    {{-- Botón de Ajuste de Crédito (solo Admin - R17) --}}
    @if(auth()->user()?->esAdmin())
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">💳 Ajuste de Crédito Excepcional</h2>
                <p class="text-sm text-gray-500">Aplica un saldo a favor para casos especiales. Se descuenta automáticamente en el próximo pago.</p>
            </div>
            <x-boton href="#" onclick="document.getElementById('modal-credito').classList.remove('hidden')" tipo="purple">
                + Aplicar Crédito
            </x-boton>
        </div>
    </div>

    <div id="modal-credito" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-xl shadow-lg max-w-md w-full mx-4">
            <h3 class="text-lg font-bold mb-4">Ajuste de Crédito</h3>
            <form action="{{ route('creditos.store', $alumno) }}" method="POST">
                @csrf
                <x-input etiqueta="Monto (negativo = crédito a favor)" nombre="amount" tipo="number" step="0.01" :requerido="true" />
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Justificación obligatoria <span class="text-red-500">*</span></label>
                    <textarea name="reason" rows="3" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="document.getElementById('modal-credito').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</button>
                    <x-boton tipoHtml="submit" tipo="primario">Guardar Ajuste</x-boton>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection

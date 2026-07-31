@extends('layouts.app')

@section('titulo', 'Mi Perfil')

@section('contenido')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">👤 Mi Perfil</h1>

        <form action="{{ route('perfil.actualizar') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input etiqueta="Nombre" nombre="first_name" :valor="$usuario->person?->first_name" :requerido="true" />
                <x-input etiqueta="Apellido" nombre="last_name" :valor="$usuario->person?->last_name" :requerido="true" />
                <x-input etiqueta="Teléfono" nombre="phone" tipo="tel" :valor="$usuario->person?->phone" />
                <x-input etiqueta="WhatsApp" nombre="whatsapp_phone" tipo="tel" :valor="$usuario->person?->whatsapp_phone" />
            </div>

            <x-input etiqueta="Dirección" nombre="address" :valor="$usuario->person?->address" />

            <hr class="my-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">🔐 Cambiar Contraseña</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input etiqueta="Contraseña Actual" nombre="password_actual" tipo="password" />
                <x-input etiqueta="Nueva Contraseña" nombre="password_nueva" tipo="password" />
                <x-input etiqueta="Confirmar Nueva Contraseña" nombre="password_nueva_confirmation" tipo="password" />
            </div>

            <div class="mt-6 flex gap-3">
                <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            </div>
        </form>
    </div>

    @if($usuario->person?->employee?->schedules->count() > 0)
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📅 Mis Horarios</h2>
        <x-tabla :cabeceras="['Día', 'Inicio', 'Fin', 'Grupo']">
            @foreach($usuario->person->employee->schedules as $horario)
            <tr>
                <td class="px-6 py-3 text-sm">
                    @php
                    $dias = [1=>'Lunes',2=>'Martes',3=>'Miércoles',4=>'Jueves',5=>'Viernes',6=>'Sábado',7=>'Domingo'];
                    @endphp
                    {{ $dias[$horario->day_of_week] ?? $horario->day_of_week }}
                </td>
                <td class="px-6 py-3 text-sm">{{ $horario->start_time?->format('H:i') }}</td>
                <td class="px-6 py-3 text-sm">{{ $horario->end_time?->format('H:i') }}</td>
                <td class="px-6 py-3 text-sm">{{ $horario->group?->name ?? 'Sin grupo' }}</td>
            </tr>
            @endforeach
        </x-tabla>
    </div>
    @endif

    @if($usuario->person?->employee?->attendances->count() > 0)
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">🕐 Mi Historial de Asistencia</h2>
        <x-tabla :cabeceras="['Fecha', 'Entrada', 'Salida', 'Estado']">
            @foreach($usuario->person->employee->attendances->take(10) as $asistencia)
            <tr>
                <td class="px-6 py-3 text-sm">{{ $asistencia->date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->entry_time }}</td>
                <td class="px-6 py-3 text-sm">{{ $asistencia->exit_time ?? '--:--' }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $asistencia->status === 'inside' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $asistencia->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $asistencia->status === 'paused' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                        {{ ucfirst($asistencia->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </x-tabla>
    </div>
    @endif

</div>
@endsection

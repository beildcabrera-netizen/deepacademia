@extends('layouts.app')

@section('titulo', $empleado->person?->full_name ?? 'Empleado')

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $empleado->person?->full_name }}</h1>
                <p class="text-gray-500">CI: {{ $empleado->person?->ci_number }}</p>
            </div>
            <div class="flex gap-2">
                <x-boton href="{{ route('empleados.edit', $empleado) }}" tipo="secundario">✏️ Editar</x-boton>
                @if($empleado->is_active)
                <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" onsubmit="return confirm('¿Desactivar este empleado?')">
                    @csrf
                    @method('DELETE')
                    <x-boton tipoHtml="submit" tipo="peligro">Desactivar</x-boton>
                </form>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Rol</p>
                <p class="font-medium">{{ $empleado->role?->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Contratación</p>
                <p class="font-medium">{{ $empleado->hire_date?->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Salario</p>
                <p class="font-medium">{{ $empleado->salary_type }} / {{ $empleado->payment_basis }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Estado</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $empleado->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $empleado->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4">
            <div>
                <p class="text-xs text-gray-500 uppercase">Tarifa Hora</p>
                <p class="font-medium">{{ $empleado->hourly_rate ? '$'.$empleado->hourly_rate : 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tarifa Día</p>
                <p class="font-medium">{{ $empleado->daily_rate ? '$'.$empleado->daily_rate : 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Salario Fijo</p>
                <p class="font-medium">{{ $empleado->fixed_salary_amount ? '$'.$empleado->fixed_salary_amount : 'N/A' }}</p>
            </div>
        </div>

        @if($empleado->person?->user)
        <div class="mt-6 pt-6 border-t">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">🔐 Permisos Especiales</h3>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" disabled {{ $empleado->person->user->can_force_close_cash ? 'checked' : '' }} class="rounded">
                    <span class="text-sm text-gray-600">Cierre forzado de caja</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" disabled {{ $empleado->person->user->can_approve_discounts ? 'checked' : '' }} class="rounded">
                    <span class="text-sm text-gray-600">Aprobar descuentos</span>
                </label>
            </div>
        </div>
        @endif
    </div>

    @if($empleado->schedules->count() > 0)
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📅 Horarios Asignados</h2>
        <x-tabla :cabeceras="['Día', 'Inicio', 'Fin', 'Grupo']">
            @foreach($empleado->schedules as $horario)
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

</div>
@endsection

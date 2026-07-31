@extends('layouts.app')

@section('titulo', 'Editar Empleado')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Empleado: {{ $empleado->person?->full_name }}</h1>

    <form action="{{ route('empleados.update', $empleado) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf
        @method('PUT')

        <x-select
            etiqueta="Rol"
            nombre="role_id"
            :valor="$empleado->role_id"
            :opciones="$roles->pluck('name', 'id')->toArray()"
            :requerido="true"
        />

        <x-input etiqueta="Fecha de Contratación" nombre="hire_date" tipo="date" :valor="$empleado->hire_date?->format('Y-m-d')" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select
                etiqueta="Tipo de Salario"
                nombre="salary_type"
                :valor="$empleado->salary_type"
                :opciones="['none' => 'Sin pago', 'hourly' => 'Por hora', 'daily' => 'Por día', 'weekly' => 'Por semana', 'biweekly' => 'Quincenal', 'monthly' => 'Mensual']"
                :requerido="true"
            />
            <x-select
                etiqueta="Base de Pago"
                nombre="payment_basis"
                :valor="$empleado->payment_basis"
                :opciones="['none' => 'Ninguna', 'attendance_hours' => 'Horas registradas', 'fixed_amount' => 'Monto fijo', 'mixed' => 'Mixto']"
                :requerido="true"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-input etiqueta="Tarifa por Hora" nombre="hourly_rate" tipo="number" step="0.01" :valor="$empleado->hourly_rate" />
            <x-input etiqueta="Tarifa por Día" nombre="daily_rate" tipo="number" step="0.01" :valor="$empleado->daily_rate" />
            <x-input etiqueta="Salario Fijo" nombre="fixed_salary_amount" tipo="number" step="0.01" :valor="$empleado->fixed_salary_amount" />
        </div>

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="attendance_required" value="1" {{ $empleado->attendance_required ? 'checked' : '' }} class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Asistencia obligatoria</span>
            </label>
        </div>

        @if(auth()->user()?->esAdmin())
        <div class="mt-4 pt-4 border-t">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">🔐 Permisos Especiales</h3>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="can_force_close_cash" value="1" {{ $empleado->person?->user?->can_force_close_cash ? 'checked' : '' }} class="rounded text-blue-600">
                    <span class="text-sm text-gray-600">Cierre forzado de caja</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="can_approve_discounts" value="1" {{ $empleado->person?->user?->can_approve_discounts ? 'checked' : '' }} class="rounded text-blue-600">
                    <span class="text-sm text-gray-600">Aprobar descuentos</span>
                </label>
            </div>
        </div>
        @endif

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Cambios</x-boton>
            <x-boton href="{{ route('empleados.show', $empleado) }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Nuevo Empleado')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💼 Registrar Empleado</h1>

    <form action="{{ route('empleados.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <x-select
            etiqueta="Persona"
            nombre="person_id"
            :opciones="$personasSinEmpleado->pluck('full_name', 'id')->toArray()"
            :requerido="true"
        />

        <x-select
            etiqueta="Rol"
            nombre="role_id"
            :opciones="$roles->pluck('name', 'id')->toArray()"
            :requerido="true"
        />

        <x-input etiqueta="Fecha de Contratación" nombre="hire_date" tipo="date" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select
                etiqueta="Tipo de Salario"
                nombre="salary_type"
                :opciones="['none' => 'Sin pago', 'hourly' => 'Por hora', 'daily' => 'Por día', 'weekly' => 'Por semana', 'biweekly' => 'Quincenal', 'monthly' => 'Mensual']"
                :requerido="true"
            />
            <x-select
                etiqueta="Base de Pago"
                nombre="payment_basis"
                :opciones="['none' => 'Ninguna', 'attendance_hours' => 'Horas registradas', 'fixed_amount' => 'Monto fijo', 'mixed' => 'Mixto']"
                :requerido="true"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-input etiqueta="Tarifa por Hora" nombre="hourly_rate" tipo="number" step="0.01" valor="0" />
            <x-input etiqueta="Tarifa por Día" nombre="daily_rate" tipo="number" step="0.01" valor="0" />
            <x-input etiqueta="Salario Fijo" nombre="fixed_salary_amount" tipo="number" step="0.01" valor="0" />
        </div>

        <div class="mt-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="attendance_required" value="1" class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Asistencia obligatoria</span>
            </label>
        </div>

        <hr class="my-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-4">🔐 Acceso al Sistema</h3>
        <div class="mt-4">
            <label class="flex items-center gap-2 mb-4">
                <input type="checkbox" name="can_login" value="1" class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Permitir inicio de sesión</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input etiqueta="Correo Electrónico" nombre="email" tipo="email" />
            <x-input etiqueta="Contraseña Temporal" nombre="password" tipo="password" ayuda="Mínimo 6 caracteres" />
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Guardar Empleado</x-boton>
            <x-boton href="{{ route('empleados.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>
@endsection

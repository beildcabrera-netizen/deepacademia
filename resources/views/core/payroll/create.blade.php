@extends('layouts.app')

@section('titulo', 'Registrar Pago a Personal')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💰 Registrar Pago a Personal</h1>

    <x-alerta tipo="error" />

    <form method="GET" action="{{ route('payroll.create') }}" class="bg-white p-6 rounded-xl shadow-sm mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Empleado</label>
        <select name="empleado_id" class="w-full border rounded-lg px-3 py-2" onchange="this.form.submit()">
            <option value="">Seleccionar...</option>
            @foreach($empleados as $emp)
                <option value="{{ $emp->id }}" {{ $empleadoId == $emp->id ? 'selected' : '' }}>
                    {{ $emp->person?->full_name }} ({{ $emp->salary_type }})
                </option>
            @endforeach
        </select>
        <p class="mt-2 text-xs text-gray-500">Selecciona un empleado para calcular horas y monto sugerido del mes actual.</p>
    </form>

    @if($empleado)
        <form action="{{ route('payroll.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
            @csrf

            <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Rol:</span>
                    <span class="font-medium">{{ $empleado->role?->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tipo Salario:</span>
                    <span class="font-medium">{{ $empleado->salary_type }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tarifa Hora:</span>
                    <span class="font-mono">{{ $empleado->hourly_rate ? '$' . $empleado->hourly_rate : 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Salario Fijo:</span>
                    <span class="font-mono">{{ $empleado->fixed_salary_amount ? '$' . $empleado->fixed_salary_amount : 'N/A' }}</span>
                </div>
                <div class="flex justify-between border-t pt-2 mt-2">
                    <span class="text-gray-600">Horas Registradas:</span>
                    <span class="font-mono font-bold">{{ number_format($horasRegistradas, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Horas Esperadas:</span>
                    <span class="font-mono">{{ number_format($horasEsperadas, 2) }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t pt-2 mt-2">
                    <span>Monto Sugerido:</span>
                    <span class="text-blue-600">${{ number_format($suggestedAmount ?? 0, 2) }}</span>
                </div>
            </div>

            <input type="hidden" name="employee_id" value="{{ $empleado->id }}">
            <input type="hidden" name="period_start" value="{{ $periodoInicio?->toDateString() }}">
            <input type="hidden" name="period_end" value="{{ $periodoFin?->toDateString() }}">

            <x-input
                etiqueta="Descripción del Período"
                nombre="period_description"
                :valor="$periodoDescripcion"
                :requerido="true"
            />

            <x-input
                etiqueta="Monto Pagado ($)"
                nombre="amount_paid"
                tipo="number"
                step="0.01"
                :valor="$suggestedAmount"
                :requerido="true"
                ayuda="Puedes modificar el monto sugerido si hay bonos o descuentos adicionales."
            />

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notas (opcional)</label>
                <textarea name="notes" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 mt-6">
                <x-boton tipoHtml="submit" tipo="primario">Guardar Pago</x-boton>
                <x-boton href="{{ route('payroll.index') }}" tipo="blanco">Cancelar</x-boton>
            </div>
        </form>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800 text-sm">
            ⚠️ Selecciona un empleado para ver la información de pago.
        </div>
    @endif
</div>
@endsection

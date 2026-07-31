@extends('layouts.app')

@section('titulo', 'Detalle de Pago')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $registro->employee?->person?->full_name }}</h1>
                <p class="text-gray-500">{{ $registro->employee?->role?->name }}</p>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                Pagado
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-6 text-sm">
            <div><p class="text-gray-500">Período</p><p class="font-medium">{{ $registro->period_description }}</p></div>
            <div><p class="text-gray-500">Fecha de Pago</p><p class="font-medium">{{ $registro->paid_at?->format('d/m/Y H:i') }}</p></div>
            <div><p class="text-gray-500">Horas Registradas</p><p class="font-mono">{{ number_format($registro->hours_registered, 2) }}</p></div>
            <div><p class="text-gray-500">Horas Esperadas</p><p class="font-mono">{{ number_format($registro->hours_expected, 2) }}</p></div>
            <div><p class="text-gray-500">Horas Pagables</p><p class="font-mono">{{ number_format($registro->hours_payable, 2) }}</p></div>
            <div><p class="text-gray-500">Monto Sugerido</p><p class="font-mono text-blue-600">${{ number_format($registro->suggested_amount ?? 0, 2) }}</p></div>
        </div>

        <div class="border-t pt-4 mt-4 flex justify-between text-lg font-bold">
            <span>Total Pagado:</span>
            <span class="text-green-700">${{ number_format($registro->amount_paid, 2) }}</span>
        </div>

        <div class="mt-6 bg-gray-50 rounded-lg p-4 text-sm">
            <p class="text-gray-600 font-medium">Snapshot de configuración al momento del pago:</p>
            <ul class="mt-2 space-y-1 text-gray-500">
                <li><span class="font-medium">Tipo de salario:</span> {{ $registro->salary_type_snapshot }}</li>
                <li><span class="font-medium">Base de pago:</span> {{ $registro->payment_basis_snapshot }}</li>
                <li><span class="font-medium">Tarifa por hora:</span> {{ $registro->hourly_rate_snapshot ? '$' . $registro->hourly_rate_snapshot : 'N/A' }}</li>
                <li><span class="font-medium">Salario fijo:</span> {{ $registro->fixed_salary_snapshot ? '$' . $registro->fixed_salary_snapshot : 'N/A' }}</li>
            </ul>
        </div>

        @if($registro->notes)
            <div class="mt-4 text-sm text-gray-600">
                <strong>Notas:</strong> {{ $registro->notes }}
            </div>
        @endif

        <div class="mt-6">
            <x-boton href="{{ route('payroll.index') }}" tipo="blanco">← Volver</x-boton>
        </div>
    </div>
</div>
@endsection

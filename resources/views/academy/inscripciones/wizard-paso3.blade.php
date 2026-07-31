@extends('layouts.app')

@section('titulo', 'Inscripción - Paso 3')

@section('contenido')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">✓</span>
                <span class="font-medium text-green-600">Alumno</span>
            </div>
            <div class="h-1 flex-1 bg-green-500 mx-4"></div>
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">✓</span>
                <span class="font-medium text-green-600">Plan y Grupo</span>
            </div>
            <div class="h-1 flex-1 bg-green-500 mx-4"></div>
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">3</span>
                <span class="font-medium text-blue-600">Pago</span>
            </div>
            <div class="h-1 flex-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 opacity-50">
                <span class="w-8 h-8 rounded-full bg-gray-300 text-white flex items-center justify-center text-sm font-bold">4</span>
                <span class="font-medium">Confirmación</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Paso 3: Pago de Inscripción</h2>
        <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Alumno:</span>
                <span class="font-medium">{{ $alumno->person?->full_name }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Plan:</span>
                <span class="font-medium">{{ $plan->name }} ({{ $plan->duration_days }} días)</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Grupo:</span>
                <span class="font-medium">{{ $grupo->name }} | {{ $grupo->schedule_start?->format('H:i') }} - {{ $grupo->schedule_end?->format('H:i') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Profesor:</span>
                <span class="font-medium">{{ $grupo->professor?->person?->full_name ?? 'Sin asignar' }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Antigüedad:</span>
                <span class="font-medium">{{ $alumno->enrollment_date ? $alumno->enrollment_date->diffInMonths(now()) . ' meses' : 'Nueva inscripción' }}</span>
            </div>
            <div class="border-t pt-2 mt-2 flex justify-between text-lg font-bold">
                <span>Precio del Plan:</span>
                <span class="text-blue-600">${{ number_format($plan->price, 2) }}</span>
            </div>
        </div>

        <form action="{{ route('inscripciones.wizard-confirmar') }}" method="POST">
            @csrf
            <input type="hidden" name="student_id" value="{{ $alumno->id }}">
            <input type="hidden" name="group_id" value="{{ $grupo->id }}">
            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
            <input type="hidden" name="price_paid" value="{{ $plan->price }}">
            <input type="hidden" name="start_date" value="{{ now()->format('Y-m-d') }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <x-select
                    etiqueta="Método de Pago"
                    nombre="payment_method"
                    :opciones="['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'card' => 'Tarjeta']"
                    :requerido="true"
                />

                <x-select
                    etiqueta="Promoción (opcional)"
                    nombre="promotion_id"
                    :opciones="['' => 'Sin promoción'] + $promociones->mapWithKeys(fn($p) => [$p->id => $p->name . ' (' . ($p->type === 'percentage' ? $p->value . '%' : '$' . $p->value) . ')'])->toArray()"
                />
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6">
                <p class="text-sm text-yellow-800">
                    💡 <strong>Nota:</strong> Al confirmar, se generará la inscripción, el recibo de pago y la tarjeta de acceso (si no tiene).
                </p>
            </div>

            <div class="flex gap-3">
                <x-boton tipoHtml="submit" tipo="primario">✅ Confirmar e Inscribir</x-boton>
                <x-boton href="{{ route('inscripciones.wizard-paso2', ['alumno_id' => $alumno->id, 'plan_id' => $plan->id]) }}" tipo="blanco">← Atrás</x-boton>
            </div>
        </form>
    </div>
</div>
@endsection

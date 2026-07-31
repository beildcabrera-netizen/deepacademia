@extends('layouts.app')

@section('titulo', $persona->full_name)

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $persona->full_name }}</h1>
                <p class="text-gray-500 mt-1">CI: {{ $persona->ci_number }}</p>
            </div>
            <div class="flex gap-2">
                <x-boton href="{{ route('personas.edit', $persona) }}" tipo="secundario">✏️ Editar</x-boton>
                @if(!$persona->employee)
                <x-boton href="{{ route('empleados.create', ['persona_id' => $persona->id]) }}" tipo="primario">
                    + Empleado
                </x-boton>
                @endif
                @if(!$persona->student)
                <x-boton href="{{ route('alumnos.create', ['persona_id' => $persona->id]) }}" tipo="exito">
                    + Alumno
                </x-boton>
                @endif
                @if(!$persona->card)
                <x-boton href="{{ route('tarjetas.create', ['persona_id' => $persona->id]) }}" tipo="primario">
                    🎫 Tarjeta
                </x-boton>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Teléfono</p>
                <p class="font-medium">{{ $persona->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">WhatsApp</p>
                <p class="font-medium">{{ $persona->whatsapp_phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Nacimiento</p>
                <p class="font-medium">{{ $persona->birth_date?->format('d/m/Y') ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Dirección</p>
                <p class="font-medium">{{ $persona->address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($persona->employee)
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
        <h2 class="text-lg font-semibold mb-4">💼 Información de Empleado</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-500 uppercase">Rol</p>
                <p class="font-medium">{{ $persona->employee->role?->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tipo de Salario</p>
                <p class="font-medium">{{ $persona->employee->salary_type }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Base de Pago</p>
                <p class="font-medium">{{ $persona->employee->payment_basis }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Estado</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $persona->employee->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $persona->employee->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
        <div class="mt-4">
            <x-boton href="{{ route('empleados.show', $persona->employee) }}" tipo="blanco">Ver ficha completa →</x-boton>
        </div>
    </div>
    @endif

    @if($persona->student)
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
        <h2 class="text-lg font-semibold mb-4">🏊‍♂️ Información de Alumno</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-500 uppercase">Fecha Inscripción</p>
                <p class="font-medium">{{ $persona->student->enrollment_date?->format('d/m/Y') ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tutor</p>
                <p class="font-medium">{{ $persona->student->tutor_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Tel. Tutor</p>
                <p class="font-medium">{{ $persona->student->tutor_phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Estado</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $persona->student->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $persona->student->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
        <div class="mt-4">
            <x-boton href="{{ route('alumnos.show', $persona->student) }}" tipo="blanco">Ver ficha completa →</x-boton>
        </div>
    </div>
    @endif

    @if($persona->card)
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
        <h2 class="text-lg font-semibold mb-4">🎫 Tarjeta de Acceso</h2>
        <div class="flex items-center gap-6">
            <div class="bg-gray-100 p-4 rounded-lg">
                {!! DNS1D::getBarcodeSVG($persona->card->barcode, 'C128', 2, 60) !!}
                <p class="text-center text-xs mt-2 font-mono">{{ $persona->card->barcode }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-sm"><span class="text-gray-500">Tipo:</span> {{ $persona->card->card_type === 'student' ? 'Alumno' : 'Empleado' }}</p>
                <p class="text-sm"><span class="text-gray-500">Impresa:</span> {{ $persona->card->printed_at?->format('d/m/Y H:i') }}</p>
                <p class="text-sm"><span class="text-gray-500">Reimpresiones:</span> {{ $persona->card->reprinted_count }}</p>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@extends('layouts.app')

@section('titulo', 'Inscripción #' . $inscripcion->id)

@section('contenido')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $inscripcion->student?->person?->full_name }}</h1>
                <p class="text-gray-500">CI: {{ $inscripcion->student?->person?->ci_number }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium
            {{ $inscripcion->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
            {{ $inscripcion->status === 'frozen' ? 'bg-yellow-100 text-yellow-800' : '' }}">
            {{ ucfirst($inscripcion->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div>
                <p class="text-xs text-gray-500 uppercase">Plan</p>
                <p class="font-medium">{{ $inscripcion->plan?->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Grupo</p>
                <p class="font-medium">{{ $inscripcion->group?->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Inicio</p>
                <p class="font-medium">{{ $inscripcion->start_date?->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Fin</p>
                <p class="font-medium">{{ $inscripcion->end_date?->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Pagos --}}
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">💳 Pagos Realizados</h2>
            @if($inscripcion->status === 'active')
            <x-boton href="{{ route('pagos.create', $inscripcion) }}" tipo="primario">+ Registrar Pago</x-boton>
            @endif
        </div>
        <x-tabla :cabeceras="['Recibo', 'Monto', 'Método', 'Fecha', '']">
            @forelse($inscripcion->payments as $pago)
            <tr>
                <td class="px-6 py-3 text-sm font-mono">{{ $pago->receipt_number }}</td>
                <td class="px-6 py-3 text-sm font-medium">${{ number_format($pago->amount, 2) }}</td>
                <td class="px-6 py-3 text-sm">{{ ucfirst($pago->payment_method) }}</td>
                <td class="px-6 py-3 text-sm">{{ $pago->created_at?->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-3 text-sm">
                    <a href="{{ route('pagos.recibo', $pago) }}" class="text-blue-600 hover:text-blue-900" target="_blank">Ver recibo</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Sin pagos registrados</td></tr>
            @endforelse
        </x-tabla>
    </div>

    {{-- Congelaciones --}}
    @if($inscripcion->freezes->count() > 0)
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">❄️ Congelaciones</h2>
        <x-tabla :cabeceras="['Inicio', 'Fin', 'Días', 'Estado', 'Notas']">
            @foreach($inscripcion->freezes as $congelacion)
            <tr>
                <td class="px-6 py-3 text-sm">{{ $congelacion->start_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $congelacion->end_date?->format('d/m/Y') }}</td>
                <td class="px-6 py-3 text-sm">{{ $congelacion->days_approved }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded-full {{ $congelacion->status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($congelacion->status) }}
                    </span>
                </td>
                <td class="px-6 py-3 text-sm text-gray-600">{{ Str::limit($congelacion->notes, 50) }}</td>
            </tr>
            @endforeach
        </x-tabla>
    </div>
    @endif

    {{-- Acciones --}}
    @if($inscripcion->status === 'active')
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">⚡ Acciones</h2>
        <div class="flex flex-wrap gap-3">
            <x-boton href="{{ route('congelaciones.create', $inscripcion) }}" tipo="secundario">❄️ Congelar</x-boton>
            <form action="{{ route('inscripciones.cambiar-grupo', $inscripcion) }}" method="POST" class="inline-flex gap-2 items-center">
                @csrf
                <select name="nuevo_group_id" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Cambiar a grupo...</option>
                    @foreach(\App\Models\Academy\AcademyGroup::where('is_active', true)->where('id', '!=', $inscripcion->group_id)->get() as $g)
                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->schedule_start?->format('H:i') }})</option>
                    @endforeach
                </select>
                <input type="text" name="reason" placeholder="Motivo (opcional)" class="border rounded-lg px-3 py-2 text-sm">
                <x-boton tipoHtml="submit" tipo="blanco">Cambiar Grupo</x-boton>
            </form>

            <form action="{{ route('inscripciones.cambiar-plan', $inscripcion) }}" method="POST" class="inline-flex gap-2 items-center" onsubmit="return confirm('¿Cambiar de plan? Se cerrará esta inscripción y se creará una nueva.')">
                @csrf
                <select name="nuevo_plan_id" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Cambiar a plan...</option>
                    @foreach(\App\Models\Academy\AcademyPlan::where('is_active', true)->where('id', '!=', $inscripcion->plan_id)->get() as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} (${{ number_format($p->price, 2) }})</option>
                    @endforeach
                </select>
                <x-boton tipoHtml="submit" tipo="blanco">Cambiar Plan</x-boton>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection

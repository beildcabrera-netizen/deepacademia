@extends('layouts.app')

@section('titulo', 'Mensajes de Recordatorio')

@section('contenido')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💬 Mensajes de Recordatorio</h1>
        <x-boton href="{{ route('reminders.create') }}" tipo="primario">+ Nueva Plantilla</x-boton>
    </div>

    <x-alerta tipo="exito" />

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
        <p><strong>Placeholders disponibles:</strong></p>
        <ul class="list-disc list-inside grid grid-cols-2 md:grid-cols-4 gap-1 mt-1 text-xs">
            <li><code>{name}</code> - Nombre del alumno</li>
            <li><code>{group}</code> - Grupo asignado</li>
            <li><code>{days_remaining}</code> - Días restantes</li>
            <li><code>{amount}</code> - Monto a pagar</li>
            <li><code>{age}</code> - Edad que cumple</li>
            <li><code>{tutor_name}</code> - Nombre del tutor</li>
            <li><code>{business_name}</code> - Nombre del negocio</li>
        </ul>
    </div>

    <x-tabla :cabeceras="['Tipo', 'Asunto', 'Mensaje', 'Estado', 'Acciones']">
        @forelse($plantillas as $plantilla)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $plantilla->type === 'birthday' ? 'bg-pink-100 text-pink-800' : '' }}
                        {{ $plantilla->type === 'expiration' ? 'bg-orange-100 text-orange-800' : '' }}
                        {{ $plantilla->type === 'promotion' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $plantilla->type === 'custom' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($plantilla->type) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm font-medium">{{ $plantilla->subject }}</td>
                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $plantilla->message_template }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $plantilla->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $plantilla->is_active ? 'Activa' : 'Inactiva' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm font-medium space-x-2">
                    <a href="{{ route('reminders.edit', $plantilla) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                    <a href="{{ route('reminders.test', $plantilla) }}" target="_blank" class="text-green-600 hover:text-green-900">Probar</a>
                    <form action="{{ route('reminders.destroy', $plantilla) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta plantilla?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay plantillas configuradas</td></tr>
        @endforelse
    </x-tabla>

    <div class="mt-4">{{ $plantillas->links() }}</div>
</div>
@endsection

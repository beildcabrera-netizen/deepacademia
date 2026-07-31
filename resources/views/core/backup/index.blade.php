@extends('layouts.app')

@section('titulo', 'Backup y Recuperación')

@section('contenido')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">💾 Backup y Recuperación</h1>

    <x-alerta tipo="exito" />
    <x-alerta tipo="error" />

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <h2 class="text-lg font-semibold text-gray-800">📤 Exportar Backup</h2>
            <p class="text-sm text-gray-500 mt-1">Genera un volcado completo de la base de datos y descárgalo como ZIP.</p>
            <form action="{{ route('backup.export') }}" method="GET" class="mt-4">
                <x-boton tipoHtml="submit" tipo="primario">📥 Descargar Backup</x-boton>
            </form>
            <p class="text-xs text-gray-400 mt-3">⚠️ El proceso puede tomar varios minutos según el tamaño de la BD.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <h2 class="text-lg font-semibold text-gray-800">📥 Importar Backup (Restaurar)</h2>
            <p class="text-sm text-gray-500 mt-1">Sube un archivo ZIP de backup previo para restaurar la base de datos.</p>
            <form action="{{ route('backup.import') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                @csrf
                <input type="file" name="backup_file" accept=".zip" class="block w-full text-sm border rounded-lg p-2" required>
                <div class="mt-3">
                    <x-boton tipoHtml="submit" tipo="peligro">⚠️ Restaurar Base de Datos</x-boton>
                </div>
            </form>
            <p class="text-xs text-red-500 mt-3">⚠️ Esto sobrescribirá TODOS los datos actuales. ¡Usa con precaución!</p>
        </div>
    </div>

    @if($backups)
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">🗂️ Backups en el servidor</h2>
        @forelse($backups as $backup)
            <div class="flex justify-between items-center border-b border-gray-100 py-2 last:border-0">
                <div>
                    <p class="text-sm font-mono text-gray-800">{{ $backup['name'] }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($backup['size'] / 1024, 2) }} KB · {{ \Carbon\Carbon::createFromTimestamp($backup['date'])->format('d/m/Y H:i') }}</p>
                </div>
                <form action="{{ route('backup.destroy', $backup['name']) }}" method="POST" onsubmit="return confirm('¿Eliminar este backup?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-600 hover:text-red-900 font-medium">Eliminar</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-gray-500">No hay backups guardados en el servidor.</p>
        @endforelse
    </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold mb-4">📋 Historial de Backup</h2>
        <x-tabla :cabeceras="['Acción', 'Archivo', 'Tamaño', 'Fecha', 'Usuario', 'Notas']">
            @forelse($logs as $log)
                <tr>
                    <td class="px-6 py-3 text-sm">
                        <span class="px-2 py-1 text-xs rounded-full {{ $log->action === 'export' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-sm font-mono">{{ $log->file_name }}</td>
                    <td class="px-6 py-3 text-sm">{{ $log->file_size ? number_format($log->file_size / 1024, 2) : '—' }} KB</td>
                    <td class="px-6 py-3 text-sm">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-3 text-sm">{{ $log->performed_by }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $log->notes }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Sin registros de backup</td></tr>
            @endforelse
        </x-tabla>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</div>
@endsection

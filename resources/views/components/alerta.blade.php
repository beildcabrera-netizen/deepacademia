@props(['tipo' => 'info', 'mensaje'])

@php
$colores = [
    'exito' => 'bg-green-100 border-green-400 text-green-700',
    'error' => 'bg-red-100 border-red-400 text-red-700',
    'info' => 'bg-blue-100 border-blue-400 text-blue-700',
    'advertencia' => 'bg-yellow-100 border-yellow-400 text-yellow-700',
];
@endphp

@if(session($tipo) || isset($mensaje))
<div class="{{ $colores[$tipo] ?? $colores['info'] }} border px-4 py-3 rounded relative mb-4" role="alert">
    <span class="block sm:inline">{{ $mensaje ?? session($tipo) }}</span>
</div>
@endif

@props([
    'tipo' => 'primario',
    'href' => null,
    'tipoHtml' => 'button'
])

@php
$estilos = [
    'primario' => 'bg-blue-600 hover:bg-blue-700 text-white',
    'secundario' => 'bg-gray-200 hover:bg-gray-300 text-gray-800',
    'peligro' => 'bg-red-600 hover:bg-red-700 text-white',
    'exito' => 'bg-green-600 hover:bg-green-700 text-white',
    'blanco' => 'bg-white border border-gray-300 hover:bg-gray-50 text-gray-700',
    'purple' => 'bg-purple-600 hover:bg-purple-700 text-white',
];
$clase = $estilos[$tipo] ?? $estilos['primario'];
@endphp

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => "inline-flex items-center px-4 py-2 rounded-lg font-medium text-sm transition {$clase}"]) }}>
    {{ $slot }}
</a>
@else
<button type="{{ $tipoHtml }}" {{ $attributes->merge(['class' => "inline-flex items-center px-4 py-2 rounded-lg font-medium text-sm transition {$clase}"]) }}>
    {{ $slot }}
</button>
@endif

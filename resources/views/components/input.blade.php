@props([
    'etiqueta',
    'nombre',
    'tipo' => 'text',
    'valor' => null,
    'requerido' => false,
    'ayuda' => null
])

<div class="mb-4">
    <label for="{{ $nombre }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $etiqueta }}
        @if($requerido)<span class="text-red-500">*</span>@endif
    </label>
    <input
        type="{{ $tipo }}"
        name="{{ $nombre }}"
        id="{{ $nombre }}"
        value="{{ old($nombre, $valor) }}"
        @if($requerido) required @endif
        {{ $attributes->merge(['class' => 'w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500']) }}
    >
    @error($nombre)
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @if($ayuda)
    <p class="mt-1 text-xs text-gray-500">{{ $ayuda }}</p>
    @endif
</div>

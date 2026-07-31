@props([
    'etiqueta',
    'nombre',
    'opciones' => [],
    'valor' => null,
    'requerido' => false,
    'placeholder' => 'Selecciona una opción'
])

<div class="mb-4">
    <label for="{{ $nombre }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $etiqueta }}
        @if($requerido)<span class="text-red-500">*</span>@endif
    </label>
    <select
        name="{{ $nombre }}"
        id="{{ $nombre }}"
        @if($requerido) required @endif
        {{ $attributes->merge(['class' => 'w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($opciones as $clave => $texto)
        <option value="{{ $clave }}" @selected(old($nombre, $valor) == $clave)>{{ $texto }}</option>
        @endforeach
    </select>
    @error($nombre)
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

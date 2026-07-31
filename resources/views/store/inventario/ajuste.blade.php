@extends('layouts.app')

@section('titulo', 'Ajuste de Inventario')

@section('contenido')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📊 Ajuste de Inventario</h1>

    <form action="{{ route('inventario.store-ajuste') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="mb-4">
            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Producto<span class="text-red-500">*</span></label>
            <select name="product_id" id="product_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Selecciona un producto</option>
                @foreach($productos as $producto)
                <option value="{{ $producto->id }}" data-variants="{{ json_encode($producto->variants->map(fn ($v) => ['id' => $v->id, 'name' => $v->variant_name, 'stock' => $v->stock])) }}"
                    @selected(old('product_id') == $producto->id)>
                    {{ $producto->name }} (Stock: {{ $producto->stock }})
                </option>
                @endforeach
            </select>
            @error('product_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="variant_id" class="block text-sm font-medium text-gray-700 mb-1">Variante (si aplica)</label>
            <select name="variant_id" id="variant_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Producto sin variante</option>
            </select>
            @error('variant_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipo de movimiento<span class="text-red-500">*</span></label>
            <select name="type" id="type" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Selecciona el tipo</option>
                <option value="entry" @selected(old('type') === 'entry')>Entrada</option>
                <option value="exit" @selected(old('type') === 'exit')>Salida</option>
                <option value="adjustment" @selected(old('type') === 'adjustment')>Ajuste</option>
            </select>
            @error('type')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <x-input etiqueta="Cantidad" nombre="quantity" tipo="number" :requerido="true" />
            <x-input etiqueta="Documento de referencia" nombre="reference_document" ayuda="Ej: OC-5, inventario físico" />
        </div>

        <div class="mb-4">
            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Motivo<span class="text-red-500">*</span></label>
            <textarea name="reason" id="reason" rows="3" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('reason') }}</textarea>
            @error('reason')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Registrar Ajuste</x-boton>
            <x-boton href="{{ route('inventario.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>

<script>
    const productosVariantes = {};
    document.querySelectorAll('#product_id option').forEach((opt) => {
        if (opt.dataset.variants) {
            productosVariantes[opt.value] = JSON.parse(opt.dataset.variants);
        }
    });

    const selectProducto = document.getElementById('product_id');
    const selectVariante = document.getElementById('variant_id');

    function cargarVariantes() {
        selectVariante.innerHTML = '<option value="">Producto sin variante</option>';
        const variantes = productosVariantes[selectProducto.value] || [];
        variantes.forEach((v) => {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.name + ' (Stock: ' + v.stock + ')';
            selectVariante.appendChild(opt);
        });
    }

    selectProducto.addEventListener('change', cargarVariantes);
    cargarVariantes();
</script>
@endsection

@extends('layouts.app')

@section('titulo', 'Nueva Orden de Compra')

@section('contenido')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📋 Nueva Orden de Compra</h1>

    <form action="{{ route('ordenes.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-select etiqueta="Proveedor" nombre="supplier_id" :opciones="$proveedores->pluck('name', 'id')->all()" :requerido="true" />
            <x-input etiqueta="Fecha de la orden" nombre="order_date" tipo="date" valor="{{ now()->toDateString() }}" :requerido="true" />
        </div>

        @if($errors->has('items'))
        <div class="mt-4">
            @foreach($errors->get('items') as $error)
            <p class="text-sm text-red-600">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <div class="mt-6">
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-semibold text-gray-800">Productos</h2>
                <x-boton tipoHtml="button" tipo="secundario" id="btn-agregar-item">+ Agregar Producto</x-boton>
            </div>

            <div class="border rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variante</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Cantidad</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-28">Costo unit.</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-28">Subtotal</th>
                            <th class="px-4 py-3 w-12"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body" class="bg-white divide-y divide-gray-200">
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end items-center gap-4">
                <span class="text-sm text-gray-600">Total:</span>
                <span id="total-orden" class="text-2xl font-bold text-gray-800">$0.00</span>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <x-boton tipoHtml="submit" tipo="primario">Crear Orden</x-boton>
            <x-boton href="{{ route('ordenes.index') }}" tipo="blanco">Cancelar</x-boton>
        </div>
    </form>
</div>

<script>
    const productosDisponibles = @json($productos->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'cost' => (float) $p->cost,
        'variants' => $p->variants->map(fn ($v) => ['id' => $v->id, 'name' => $v->variant_name])->all(),
    ]));

    const cuerpo = document.getElementById('items-body');
    const totalSpan = document.getElementById('total-orden');
    let contador = 0;

    function opcionesProducto(seleccionado) {
        return '<option value="">Selecciona...</option>' + productosDisponibles.map((p) =>
            '<option value="' + p.id + '"' + (parseInt(seleccionado) === p.id ? ' selected' : '') + '>' + p.name + '</option>'
        ).join('');
    }

    function opcionesVariante(variantes, seleccionado) {
        if (!variantes.length) {
            return '<option value="">Sin variante</option>';
        }
        return '<option value="">Sin variante</option>' + variantes.map((v) =>
            '<option value="' + v.id + '"' + (parseInt(seleccionado) === v.id ? ' selected' : '') + '>' + v.name + '</option>'
        ).join('');
    }

    function recalcular() {
        let total = 0;
        cuerpo.querySelectorAll('tr[data-item]').forEach((fila) => {
            const cantidad = parseFloat(fila.querySelector('.campo-cantidad').value) || 0;
            const costo = parseFloat(fila.querySelector('.campo-costo').value) || 0;
            const subtotal = cantidad * costo;
            fila.querySelector('.campo-subtotal').textContent = '$' + subtotal.toFixed(2);
            total += subtotal;
        });
        totalSpan.textContent = '$' + total.toFixed(2);
    }

    function agregarFila(productoId, varianteId, cantidad, costo) {
        const fila = document.createElement('tr');
        fila.dataset.item = contador;
        const idx = contador;
        contador++;

        fila.innerHTML = `
            <td class="px-4 py-3">
                <select name="items[${idx}][product_id]" class="campo-producto w-full px-2 py-1.5 border border-gray-300 rounded-lg text-sm" required>
                    ${opcionesProducto(productoId)}
                </select>
            </td>
            <td class="px-4 py-3">
                <select name="items[${idx}][variant_id]" class="campo-variante w-full px-2 py-1.5 border border-gray-300 rounded-lg text-sm">
                    <option value="">Sin variante</option>
                </select>
            </td>
            <td class="px-4 py-3">
                <input type="number" name="items[${idx}][quantity]" value="${cantidad ?? 1}" min="1" class="campo-cantidad w-full px-2 py-1.5 border border-gray-300 rounded-lg text-sm" required>
            </td>
            <td class="px-4 py-3">
                <input type="number" name="items[${idx}][unit_cost]" value="${costo ?? ''}" min="0" step="0.01" class="campo-costo w-full px-2 py-1.5 border border-gray-300 rounded-lg text-sm" required>
            </td>
            <td class="px-4 py-3">
                <span class="campo-subtotal text-sm font-medium text-gray-700">$0.00</span>
            </td>
            <td class="px-4 py-3 text-center">
                <button type="button" class="btn-eliminar text-red-600 hover:text-red-900 text-lg leading-none">×</button>
            </td>
        `;

        const selectProducto = fila.querySelector('.campo-producto');
        const selectVariante = fila.querySelector('.campo-variante');
        const campoCosto = fila.querySelector('.campo-costo');

        function obtenerProducto() {
            return productosDisponibles.find((p) => p.id === parseInt(selectProducto.value)) || null;
        }

        function actualizarVariantes(seleccionado) {
            const producto = obtenerProducto();
            selectVariante.innerHTML = opcionesVariante(producto ? producto.variants : [], seleccionado);
        }

        function actualizarCosto() {
            const producto = obtenerProducto();
            if (producto && !campoCosto.dataset.editable) {
                campoCosto.value = producto.cost.toFixed(2);
            }
            if (producto && !selectVariante.value) {
                selectVariante.innerHTML = opcionesVariante(producto.variants, null);
            } else if (!producto) {
                selectVariante.innerHTML = opcionesVariante([], null);
            }
            recalcular();
        }

        selectProducto.addEventListener('change', () => {
            delete campoCosto.dataset.editable;
            actualizarVariantes(null);
            actualizarCosto();
        });
        selectVariante.addEventListener('change', recalcular);
        campoCosto.addEventListener('input', () => {
            campoCosto.dataset.editable = '1';
            recalcular();
        });
        fila.querySelector('.campo-cantidad').addEventListener('input', recalcular);
        fila.querySelector('.btn-eliminar').addEventListener('click', () => {
            fila.remove();
            recalcular();
        });

        cuerpo.appendChild(fila);
        actualizarVariantes(varianteId);
        actualizarCosto();
    }

    document.getElementById('btn-agregar-item').addEventListener('click', () => agregarFila());
    agregarFila();
</script>
@endsection

@extends('layouts.app')

@section('titulo', 'Punto de Venta')

@section('contenido')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">💳 Punto de Venta</h1>
        <div class="flex items-center gap-3">
            <div class="bg-white rounded-lg shadow-sm border px-4 py-2 text-sm">
                <span class="text-gray-500">Caja: </span>
                <span class="font-medium text-green-600">Abierta</span>
                <span class="text-gray-400 mx-1">·</span>
                <span class="text-gray-500">Turno:</span>
                <span class="font-medium">
                    {{ $sesionCaja->shift === 'morning' ? 'Mañana' : ($sesionCaja->shift === 'afternoon' ? 'Tarde' : 'Noche') }}
                </span>
                <span class="text-gray-400 mx-1">·</span>
                <span class="text-gray-500">Operador:</span>
                <span class="font-medium">{{ $sesionCaja->operator?->person?->full_name ?? 'N/A' }}</span>
            </div>
            <x-boton href="{{ route('ventas.historial') }}" tipo="secundario">Historial</x-boton>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <div class="flex gap-4">
        <input type="text" id="buscador-producto" placeholder="🔍 Buscar producto por nombre o código..."
            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="flex flex-wrap gap-2">
                {{-- Categorías como tabs --}}
                @foreach($categorias as $categoria)
                <button type="button"
                    class="tab-categoria px-4 py-2 rounded-lg text-sm font-medium border transition
                    {{ $loop->first ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                    data-categoria="{{ $categoria->id }}">
                    {{ $categoria->name }}
                </button>
                @endforeach
            </div>

            <div id="grid-productos" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($categorias as $categoria)
                    @foreach($categoria->products as $prod)
                    <div class="producto-card bg-white rounded-xl shadow-sm border p-4 flex flex-col"
                        data-categoria="{{ $categoria->id }}"
                        data-producto-id="{{ $prod->id }}"
                        data-nombre="{{ $prod->name }}"
                        data-codigo="{{ $prod->code }}"
                        data-precio="{{ $prod->sale_price }}">
                        @if($prod->image)
                        <img src="{{ asset('storage/' . $prod->image) }}" alt="{{ $prod->name }}" class="h-24 w-full object-cover rounded-lg mb-2">
                        @else
                        <div class="h-24 w-full bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs mb-2">
                            Sin imagen
                        </div>
                        @endif
                        <div class="text-xs text-gray-500">{{ $prod->code }}</div>
                        <div class="font-medium text-gray-800 text-sm">{{ $prod->name }}</div>
                        <div class="text-sm text-gray-500 mt-0.5">
                            Stock: <span class="{{ $prod->stock <= $prod->min_stock ? 'text-red-600 font-medium' : '' }}">{{ $prod->stock }}</span>
                        </div>
                        <div class="mt-auto pt-3 space-y-2">
                            @if($prod->has_variants && $prod->variants->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($prod->variants as $variante)
                                <button type="button"
                                    class="btn-variante px-2 py-1 text-xs border rounded-lg text-gray-700 hover:bg-blue-50"
                                    data-variante-id="{{ $variante->id }}"
                                    data-variante-nombre="{{ $variante->variant_name }}"
                                    data-variante-precio="{{ $variante->price ?? $prod->sale_price }}"
                                    @if($variante->stock <= 0) disabled @endif>
                                    {{ $variante->variant_name }} · ${{ number_format($variante->price ?? $prod->sale_price, 2) }}
                                </button>
                                @endforeach
                            </div>
                            @else
                            <button type="button"
                                class="btn-producto w-full px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition"
                                @if($prod->stock <= 0) disabled @endif>
                                + Agregar · ${{ number_format($prod->sale_price, 2) }}
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-4 h-fit lg:sticky lg:top-4">
            <h2 class="font-semibold text-gray-800 mb-3">🛒 Carrito</h2>
            <div id="carrito-items" class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                <p class="text-sm text-gray-400 text-center py-6">El carrito está vacío</p>
            </div>

            <div class="mt-3 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span id="subtotal-carrito">$0.00</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Descuento (máx. {{ $limiteDescuento }}%)</span>
                    <span id="descuento-info">$0.00</span>
                </div>
                <div class="flex justify-between items-center text-lg font-bold text-gray-800 border-t pt-2">
                    <span>Total</span>
                    <span id="total-carrito">$0.00</span>
                </div>
            </div>

            <div class="mt-3">
                <label for="campo-descuento" class="block text-xs font-medium text-gray-600 mb-1">Descuento</label>
                <div class="flex gap-2">
                    <input type="number" id="campo-descuento" min="0" step="0.01" value="0" placeholder="0.00"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    <x-boton tipoHtml="button" tipo="secundario" id="btn-vaciar">Vaciar</x-boton>
                </div>
            </div>

            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-600 mb-1">Método de pago</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="btn-pago px-3 py-2 rounded-lg border text-sm font-medium bg-blue-600 text-white border-blue-600" data-metodo="cash">Efectivo</button>
                    <button type="button" class="btn-pago px-3 py-2 rounded-lg border text-sm font-medium bg-white text-gray-700 border-gray-300" data-metodo="transfer">Transferencia</button>
                    <button type="button" class="btn-pago px-3 py-2 rounded-lg border text-sm font-medium bg-white text-gray-700 border-gray-300" data-metodo="card">Tarjeta</button>
                    <button type="button" class="btn-pago px-3 py-2 rounded-lg border text-sm font-medium bg-white text-gray-700 border-gray-300" data-metodo="mixed">Mixto</button>
                </div>
                <div id="monto-mixto" class="mt-2 space-y-2 hidden">
                    <x-input etiqueta="Monto en efectivo" nombre="monto_efectivo" tipo="number" step="0.01" valor="0" />
                    <x-input etiqueta="Monto en transferencia" nombre="monto_transferencia" tipo="number" step="0.01" valor="0" />
                    <x-input etiqueta="Monto en tarjeta" nombre="monto_tarjeta" tipo="number" step="0.01" valor="0" />
                </div>
            </div>

            <div class="mt-4">
                <x-boton tipoHtml="button" tipo="exito" id="btn-finalizar" class="w-full justify-center">Finalizar Venta</x-boton>
            </div>
        </div>
    </div>
</div>

<form id="form-venta" action="{{ route('ventas.store') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="payment_method" id="input-payment-method" value="cash">
    <input type="hidden" name="descuento" id="input-descuento" value="0">
    <input type="hidden" name="total" id="input-total" value="0">
    <input type="hidden" name="monto_efectivo" id="input-monto-efectivo" value="0">
    <input type="hidden" name="monto_transferencia" id="input-monto-transferencia" value="0">
    <input type="hidden" name="monto_tarjeta" id="input-monto-tarjeta" value="0">
</form>

<script>
    let carrito = [];
    let metodoPago = 'cash';
    const limiteDescuento = {{ $limiteDescuento }};

    const buscador = document.getElementById('buscador-producto');

    function filtrarProductos() {
        const busqueda = buscador.value.toLowerCase().trim();
        const categoriaActiva = document.querySelector('.tab-categoria.bg-blue-600')?.dataset.categoria || null;

        document.querySelectorAll('.producto-card').forEach((card) => {
            const coincideCategoria = !categoriaActiva || card.dataset.categoria === categoriaActiva;
            const nombre = (card.dataset.nombre || '').toLowerCase();
            const codigo = (card.dataset.codigo || '').toLowerCase();
            const coincideBusqueda = !busqueda || nombre.includes(busqueda) || codigo.includes(busqueda);
            card.style.display = coincideCategoria && coincideBusqueda ? '' : 'none';
        });
    }

    document.querySelectorAll('.tab-categoria').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.tab-categoria').forEach((t) => {
                t.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
                t.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });
            tab.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
            tab.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            filtrarProductos();
        });
    });

    buscador.addEventListener('input', filtrarProductos);

    function agregarAlCarrito(productoId, nombre, precio, varianteId = null, varianteNombre = null) {
        const existente = carrito.find((item) => item.product_id === productoId && item.variant_id === varianteId);
        if (existente) {
            existente.quantity += 1;
        } else {
            carrito.push({
                product_id: productoId,
                variant_id: varianteId,
                nombre: nombre + (varianteNombre ? ' · ' + varianteNombre : ''),
                unit_price: parseFloat(precio),
                quantity: 1,
            });
        }
        renderCarrito();
    }

    function renderCarrito() {
        const contenedor = document.getElementById('carrito-items');
        const subtotalSpan = document.getElementById('subtotal-carrito');
        contenedor.innerHTML = '';
        if (!carrito.length) {
            contenedor.innerHTML = '<p class="text-sm text-gray-400 text-center py-6">El carrito está vacío</p>';
        }
        let subtotal = 0;
        carrito.forEach((item, index) => {
            subtotal += item.unit_price * item.quantity;
            const fila = document.createElement('div');
            fila.className = 'py-2 flex items-center justify-between gap-2';
            fila.innerHTML = `
                <div class="min-w-0">
                    <div class="text-sm font-medium text-gray-800 truncate">${item.nombre}</div>
                    <div class="text-xs text-gray-500">$${item.unit_price.toFixed(2)} × ${item.quantity}</div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="flex items-center gap-1">
                        <button type="button" class="btn-menos text-gray-400 hover:text-gray-700 px-1" data-index="${index}">−</button>
                        <button type="button" class="btn-mas text-gray-400 hover:text-gray-700 px-1" data-index="${index}">+</button>
                    </div>
                    <span class="text-sm font-bold text-gray-800">$${(item.unit_price * item.quantity).toFixed(2)}</span>
                    <button type="button" class="btn-quitar text-red-600 hover:text-red-900 px-1" data-index="${index}">✕</button>
                </div>
            `;
            contenedor.appendChild(fila);
        });
        subtotalSpan.textContent = '$' + subtotal.toFixed(2);
        recalcularTotales();
    }

    document.getElementById('carrito-items').addEventListener('click', (e) => {
        const index = parseInt(e.target.dataset.index);
        if (isNaN(index)) return;
        if (e.target.classList.contains('btn-mas')) {
            carrito[index].quantity += 1;
        } else if (e.target.classList.contains('btn-menos')) {
            carrito[index].quantity -= 1;
            if (carrito[index].quantity <= 0) carrito.splice(index, 1);
        } else if (e.target.classList.contains('btn-quitar')) {
            carrito.splice(index, 1);
        }
        renderCarrito();
    });

    function recalcularTotales() {
        let subtotal = carrito.reduce((acc, item) => acc + item.unit_price * item.quantity, 0);
        const descuentoInput = document.getElementById('campo-descuento');
        const maxDescuento = subtotal * (limiteDescuento / 100);
        let descuento = parseFloat(descuentoInput.value) || 0;
        if (descuento > maxDescuento) {
            descuento = maxDescuento;
            descuentoInput.value = descuento.toFixed(2);
        }
        if (descuento > subtotal) {
            descuento = subtotal;
            descuentoInput.value = descuento.toFixed(2);
        }
        const total = Math.max(0, subtotal - descuento);
        document.getElementById('descuento-info').textContent = '$' + descuento.toFixed(2);
        document.getElementById('total-carrito').textContent = '$' + total.toFixed(2);
        document.getElementById('input-descuento').value = descuento.toFixed(2);
        document.getElementById('input-total').value = total.toFixed(2);
    }

    document.getElementById('campo-descuento').addEventListener('input', recalcularTotales);
    document.getElementById('btn-vaciar').addEventListener('click', () => {
        carrito = [];
        document.getElementById('campo-descuento').value = '0';
        renderCarrito();
    });

    document.querySelectorAll('.btn-pago').forEach((btn) => {
        btn.addEventListener('click', () => {
            metodoPago = btn.dataset.metodo;
            document.querySelectorAll('.btn-pago').forEach((b) => {
                b.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
                b.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });
            btn.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
            btn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            document.getElementById('monto-mixto').classList.toggle('hidden', metodoPago !== 'mixed');
            document.getElementById('input-payment-method').value = metodoPago;
        });
    });

    document.getElementById('grid-productos').addEventListener('click', (e) => {
        const btnProducto = e.target.closest('.btn-producto');
        if (btnProducto) {
            const card = btnProducto.closest('.producto-card');
            agregarAlCarrito(card.dataset.productoId, card.dataset.nombre, card.dataset.precio);
            return;
        }
        const btnVariante = e.target.closest('.btn-variante');
        if (btnVariante) {
            const card = btnVariante.closest('.producto-card');
            agregarAlCarrito(
                card.dataset.productoId,
                card.dataset.nombre,
                btnVariante.dataset.variantePrecio,
                btnVariante.dataset.varianteId,
                btnVariante.dataset.varianteNombre
            );
        }
    });

    document.getElementById('btn-finalizar').addEventListener('click', () => {
        if (!carrito.length) {
            alert('El carrito está vacío.');
            return;
        }
        const form = document.getElementById('form-venta');
        form.querySelectorAll('input[name^="items["]').forEach((el) => el.remove());

        document.getElementById('input-monto-efectivo').value =
            document.querySelector('input[name="monto_efectivo"]')?.value || '0';
        document.getElementById('input-monto-transferencia').value =
            document.querySelector('input[name="monto_transferencia"]')?.value || '0';
        document.getElementById('input-monto-tarjeta').value =
            document.querySelector('input[name="monto_tarjeta"]')?.value || '0';

        carrito.forEach((item, index) => {
            const crear = (nombre, valor) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = nombre;
                input.value = valor;
                form.appendChild(input);
            };
            crear('items[' + index + '][product_id]', item.product_id);
            if (item.variant_id) {
                crear('items[' + index + '][variant_id]', item.variant_id);
            }
            crear('items[' + index + '][quantity]', item.quantity);
            crear('items[' + index + '][unit_price]', item.unit_price.toFixed(2));
        });

        form.submit();
    });
</script>
@endsection

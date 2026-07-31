@extends('layouts.app')

@section('titulo', 'Panel Tienda')

@section('contenido')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">🛒 Panel Tienda</h1>

    @if(!$sesionAbierta)
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg flex items-center justify-between">
        <span>⚠️ No hay una caja abierta. Abre la caja antes de realizar ventas en el POS.</span>
        <a href="{{ route('caja.apertura') }}" class="inline-flex items-center px-4 py-2 rounded-lg font-medium text-sm bg-yellow-500 hover:bg-yellow-600 text-white transition">
            Abrir Caja
        </a>
    </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('ventas.pos') }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">💳</div>
            <div class="mt-2 font-bold">Punto de Venta</div>
            <div class="text-sm text-blue-100">Registrar ventas en el POS</div>
        </a>
        <a href="{{ route('productos.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">📦</div>
            <div class="mt-2 font-bold">Productos</div>
            <div class="text-sm text-indigo-100">Catálogo y variantes</div>
        </a>
        <a href="{{ route('categorias.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">🏷️</div>
            <div class="mt-2 font-bold">Categorías</div>
            <div class="text-sm text-purple-100">Clasificar productos</div>
        </a>
        <a href="{{ route('inventario.index') }}" class="bg-teal-600 hover:bg-teal-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">📊</div>
            <div class="mt-2 font-bold">Inventario</div>
            <div class="text-sm text-teal-100">Movimientos y ajustes</div>
        </a>
        <a href="{{ route('inventario.alertas') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">⚠️</div>
            <div class="mt-2 font-bold">Alertas de Stock</div>
            <div class="text-sm text-yellow-100">Productos bajo stock</div>
        </a>
        <a href="{{ route('proveedores.index') }}" class="bg-green-600 hover:bg-green-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">🚚</div>
            <div class="mt-2 font-bold">Proveedores</div>
            <div class="text-sm text-green-100">Gestión de proveedores</div>
        </a>
        <a href="{{ route('ordenes.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">📋</div>
            <div class="mt-2 font-bold">Órdenes de Compra</div>
            <div class="text-sm text-orange-100">Reabastecimiento</div>
        </a>
        <a href="{{ route('ventas.historial') }}" class="bg-gray-700 hover:bg-gray-800 text-white rounded-lg p-6 transition shadow">
            <div class="text-3xl">🧾</div>
            <div class="mt-2 font-bold">Historial de Ventas</div>
            <div class="text-sm text-gray-300">Ventas y tickets</div>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="text-4xl font-bold text-blue-600">{{ $totalProductos }}</div>
            <div class="mt-1 text-sm text-gray-500">Productos registrados</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="text-4xl font-bold text-yellow-600">{{ $productosBajoStock }}</div>
            <div class="mt-1 text-sm text-gray-500">Productos con stock bajo o agotado</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="text-4xl font-bold text-green-600">{{ $ventasHoy }}</div>
            <div class="mt-1 text-sm text-gray-500">Ventas registradas hoy</div>
        </div>
    </div>
</div>
@endsection

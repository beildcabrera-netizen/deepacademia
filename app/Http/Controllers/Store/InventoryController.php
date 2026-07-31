<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreInventoryMovementRequest;
use App\Models\Store\StoreInventoryMovement;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductVariant;
use App\Services\Store\InventoryService;

class InventoryController extends Controller
{
    public function index()
    {
        $movimientos = StoreInventoryMovement::with('product', 'variant', 'madeBy.person')
            ->latest()
            ->paginate(15);

        return view('store.inventario.index', compact('movimientos'));
    }

    public function ajuste()
    {
        $productos = StoreProduct::with('variants')->where('is_active', true)->orderBy('name')->get();

        return view('store.inventario.ajuste', compact('productos'));
    }

    public function storeAjuste(StoreInventoryMovementRequest $request)
    {
        $producto = StoreProduct::findOrFail($request->input('product_id'));
        $variante = null;

        if ($request->filled('variant_id')) {
            $variante = StoreProductVariant::findOrFail($request->input('variant_id'));
        }

        InventoryService::registrarMovimiento(
            $producto,
            $request->input('quantity'),
            $request->input('type'),
            $request->input('reason'),
            $variante,
            $request->input('reference_document')
        );

        return redirect()->route('inventario.index')->with('exito', 'Ajuste de inventario registrado correctamente.');
    }

    public function alertas()
    {
        $productos = StoreProduct::with('variants')
            ->where(function ($query) {
                $query->whereColumn('stock', '<=', 'min_stock')
                    ->orWhere('stock', '<=', 0);
            })
            ->orderBy('stock')
            ->get();

        $variantes = StoreProductVariant::with('product')
            ->where(function ($query) {
                $query->whereColumn('stock', '<=', 0);
            })
            ->orderBy('stock')
            ->get();

        return view('store.inventario.alertas', compact('productos', 'variantes'));
    }
}

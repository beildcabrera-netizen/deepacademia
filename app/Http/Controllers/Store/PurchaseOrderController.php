<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StorePurchaseOrderRequest;
use App\Models\Store\StoreProduct;
use App\Models\Store\StorePurchaseOrder;
use App\Models\Store\StorePurchaseOrderItem;
use App\Models\Store\StoreSupplier;
use App\Services\Store\InventoryService;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $ordenes = StorePurchaseOrder::with('supplier', 'creator.person')->latest()->paginate(10);

        return view('store.ordenes.index', compact('ordenes'));
    }

    public function create()
    {
        $proveedores = StoreSupplier::where('is_active', true)->get();
        $productos = StoreProduct::with('variants')->where('is_active', true)->get();

        return view('store.ordenes.create', compact('proveedores', 'productos'));
    }

    public function store(StorePurchaseOrderRequest $request)
    {
        $orden = StorePurchaseOrder::create([
            'supplier_id' => $request->input('supplier_id'),
            'status' => 'pending',
            'total' => 0,
            'order_date' => $request->input('order_date'),
            'created_by' => auth()->id(),
        ]);

        $total = 0;
        foreach ($request->input('items') as $item) {
            $subtotal = $item['quantity'] * $item['unit_cost'];
            $total += $subtotal;

            StorePurchaseOrderItem::create([
                'purchase_order_id' => $orden->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
                'subtotal' => $subtotal,
            ]);
        }

        $orden->update(['total' => $total]);

        return redirect()->route('ordenes.show', $orden)->with('exito', 'Orden de compra creada correctamente.');
    }

    public function show(StorePurchaseOrder $orden)
    {
        $orden->load('supplier', 'creator.person', 'items.product', 'items.variant');

        return view('store.ordenes.show', compact('orden'));
    }

    public function recibir(StorePurchaseOrder $orden)
    {
        if ($orden->status !== 'pending') {
            return back()->with('error', 'Solo se pueden recibir órdenes pendientes.');
        }

        $orden->load('items.product', 'items.variant');

        foreach ($orden->items as $item) {
            InventoryService::registrarMovimiento(
                $item->product,
                $item->quantity,
                'entry',
                'Recepción de orden de compra',
                $item->variant,
                'OC-' . $orden->id
            );
        }

        $orden->update([
            'status' => 'received',
            'received_date' => now()->toDateString(),
        ]);

        return redirect()->route('ordenes.show', $orden)->with('exito', 'Orden recibida y stock actualizado.');
    }

    public function cancelar(StorePurchaseOrder $orden)
    {
        if ($orden->status !== 'pending') {
            return back()->with('error', 'Solo se pueden cancelar órdenes pendientes.');
        }

        $orden->update(['status' => 'cancelled']);

        return redirect()->route('ordenes.index')->with('exito', 'Orden de compra cancelada.');
    }
}

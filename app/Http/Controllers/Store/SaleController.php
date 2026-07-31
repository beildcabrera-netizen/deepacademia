<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreSaleRequest;
use App\Models\Core\CashSession;
use App\Models\Core\Setting;
use App\Models\Store\StoreCategory;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductVariant;
use App\Models\Store\StoreSale;
use App\Models\Store\StoreSaleItem;
use App\Services\Store\InventoryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function pos()
    {
        $sesionCaja = CashSession::where('status', 'open')->first();

        if (!$sesionCaja) {
            return redirect()->route('caja.apertura')->with('advertencia', 'Debes abrir la caja antes de realizar ventas.');
        }

        $limiteDescuento = (float) Setting::obtener('limite_descuento_porcentaje', 15);
        $categorias = StoreCategory::with('products.variants')->where('is_active', true)->get();

        return view('store.ventas.pos', compact('sesionCaja', 'categorias', 'limiteDescuento'));
    }

    public function store(StoreSaleRequest $request)
    {
        $sesionCaja = CashSession::where('status', 'open')->first();

        if (!$sesionCaja) {
            return redirect()->route('caja.apertura')->with('error', 'No hay una caja abierta.');
        }

        $items = $request->input('items', []);

        foreach ($items as $item) {
            $producto = StoreProduct::findOrFail($item['product_id']);
            $variante = isset($item['variant_id']) ? StoreProductVariant::findOrFail($item['variant_id']) : null;

            if (!InventoryService::verificarStock($producto, $item['quantity'], $variante)) {
                $nombre = $producto->name . ($variante ? ' (' . $variante->variant_name . ')' : '');

                return back()->withErrors(['items' => "Stock insuficiente para: {$nombre}"])->withInput();
            }
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $descuento = (float) $request->input('descuento', 0);
        $total = max(0, $subtotal - $descuento);

        $venta = StoreSale::create([
            'cash_session_id' => $sesionCaja->id,
            'total' => $total,
            'payment_method' => $request->input('payment_method'),
            'discount_amount' => $descuento,
            'registered_by' => auth()->id(),
            'ticket_number' => 'TICKET-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
        ]);

        foreach ($items as $item) {
            StoreSaleItem::create([
                'sale_id' => $venta->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        InventoryService::descontarPorVenta($venta);

        return redirect()->route('ventas.ticket', $venta)->with('exito', 'Venta registrada correctamente.');
    }

    public function historial()
    {
        $ventas = StoreSale::with('items.product', 'cashSession.operator.person')->latest()->paginate(15);

        return view('store.ventas.historial', compact('ventas'));
    }

    public function ticket(StoreSale $venta)
    {
        $venta->load('items.product', 'items.variant', 'cashSession.operator.person');

        return view('store.ventas.ticket', compact('venta'));
    }

    public function ticketPdf(StoreSale $venta)
    {
        $venta->load('items.product', 'items.variant', 'cashSession.operator.person');

        $pdf = Pdf::loadView('store.ventas.ticket-pdf', compact('venta'));

        return $pdf->download('ticket-' . $venta->ticket_number . '.pdf');
    }
}

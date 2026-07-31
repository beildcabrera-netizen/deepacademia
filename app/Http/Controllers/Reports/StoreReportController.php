<?php

namespace App\Http\Controllers\Reports;

use App\Exports\StoreReportExport;
use App\Http\Controllers\Controller;
use App\Models\Store\StoreCategory;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreSale;
use App\Support\CsvExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class StoreReportController extends Controller
{
    public function ventas(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', Carbon::now()->endOfMonth()->toDateString());
        $categoriaId = $request->input('categoria_id');
        $productoId = $request->input('producto_id');

        $fin = Carbon::parse($fechaFin)->endOfDay();

        $query = StoreSale::with(['items.product'])
            ->whereBetween('created_at', [$fechaInicio, $fin]);

        if ($categoriaId) {
            $query->whereHas('items.product', fn ($q) => $q->where('category_id', $categoriaId));
        }
        if ($productoId) {
            $query->whereHas('items', fn ($q) => $q->where('product_id', $productoId));
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();

        $totalVentas = $ventas->sum('total');
        $totalDescuentos = $ventas->sum('discount_amount');

        $dataChart = $ventas->groupBy(fn ($v) => Carbon::parse($v->created_at)->format('Y-m'))
            ->map(fn ($items) => $items->sum('total'));

        $categorias = StoreCategory::where('is_active', true)->get();
        $productos = StoreProduct::where('is_active', true)->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('ventas_store.csv', ['Ticket', 'Fecha', 'Método', 'Descuento', 'Total'], $ventas, fn ($v) => [
                $v->ticket_number,
                $v->created_at?->format('d/m/Y H:i'),
                $v->payment_method,
                (float) $v->discount_amount,
                (float) $v->total,
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new StoreReportExport($ventas, 'ventas'), 'ventas_store.xlsx');
        }

        if ($export === 'pdf') {
            $pdf = Pdf::loadView('reports.store.ventas-pdf', compact('ventas', 'totalVentas', 'totalDescuentos', 'fechaInicio', 'fechaFin'));

            return $pdf->download('ventas_store.pdf');
        }

        return view('reports.store.ventas', compact('ventas', 'totalVentas', 'totalDescuentos', 'dataChart', 'fechaInicio', 'fechaFin', 'categorias', 'productos', 'categoriaId', 'productoId'));
    }

    public function topProductos(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', Carbon::now()->endOfMonth()->toDateString());

        $fin = Carbon::parse($fechaFin)->endOfDay();

        $top = DB::table('store_sale_items')
            ->join('store_sales', 'store_sale_items.sale_id', '=', 'store_sales.id')
            ->join('store_products', 'store_sale_items.product_id', '=', 'store_products.id')
            ->whereBetween('store_sales.created_at', [$fechaInicio, $fin])
            ->select(
                'store_products.id',
                'store_products.name',
                DB::raw('SUM(store_sale_items.quantity) as total_vendido'),
                DB::raw('SUM(store_sale_items.subtotal) as total_ingreso')
            )
            ->groupBy('store_products.id', 'store_products.name')
            ->orderBy('total_vendido', 'desc')
            ->limit(10)
            ->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('top_productos.csv', ['Producto', 'Total Vendido', 'Total Ingreso'], $top, fn ($t) => [
                $t->name,
                $t->total_vendido,
                (float) $t->total_ingreso,
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new StoreReportExport($top, 'top'), 'top_productos.xlsx');
        }

        return view('reports.store.top-productos', compact('top', 'fechaInicio', 'fechaFin'));
    }

    public function stockBajo(Request $request)
    {
        $productos = StoreProduct::with('category')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereColumn('stock', '<=', 'min_stock')
                    ->orWhere('stock', '<=', 0);
            })
            ->orderByRaw('stock - min_stock ASC')
            ->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('stock_bajo.csv', ['Código', 'Producto', 'Categoría', 'Stock', 'Stock Mínimo', 'Estado'], $productos, fn ($p) => [
                $p->code,
                $p->name,
                $p->category?->name ?? '',
                $p->stock,
                $p->min_stock,
                $p->stock <= 0 ? 'Agotado' : 'Stock bajo',
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new StoreReportExport($productos, 'stock-bajo'), 'stock_bajo.xlsx');
        }

        if ($export === 'pdf') {
            $pdf = Pdf::loadView('reports.store.stock-bajo-pdf', compact('productos'));

            return $pdf->download('stock_bajo.pdf');
        }

        return view('reports.store.stock-bajo', compact('productos'));
    }
}

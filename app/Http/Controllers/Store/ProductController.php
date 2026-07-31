<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreProductRequest;
use App\Models\Store\StoreCategory;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = StoreProduct::with('category');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%");
            });
        }

        $productos = $query->orderBy('name')->paginate(10);

        return view('store.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = StoreCategory::where('is_active', true)->get();

        return view('store.productos.create', compact('categorias'));
    }

    public function store(StoreProductRequest $request)
    {
        $datos = $request->validated();

        if ($request->hasFile('image')) {
            $datos['image'] = $request->file('image')->store('store/products', 'public');
        }

        $producto = StoreProduct::create($datos);

        if (!empty($request->input('variantes'))) {
            foreach ($request->input('variantes') as $var) {
                StoreProductVariant::create([
                    'product_id' => $producto->id,
                    'variant_name' => $var['variant_name'],
                    'sku' => $var['sku'],
                    'price' => $var['price'] ?? $datos['sale_price'],
                    'stock' => $var['stock'] ?? 0,
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('productos.index')->with('exito', 'Producto creado correctamente.');
    }

    public function show(StoreProduct $producto)
    {
        $producto->load('category', 'variants', 'movements.product');

        return view('store.productos.show', compact('producto'));
    }

    public function edit(StoreProduct $producto)
    {
        $categorias = StoreCategory::where('is_active', true)->get();

        return view('store.productos.edit', compact('producto', 'categorias'));
    }

    public function update(StoreProductRequest $request, StoreProduct $producto)
    {
        $datos = $request->validated();

        if ($request->hasFile('image')) {
            if ($producto->image) {
                Storage::disk('public')->delete($producto->image);
            }
            $datos['image'] = $request->file('image')->store('store/products', 'public');
        }

        $producto->update($datos);

        if (!empty($request->input('variantes'))) {
            foreach ($request->input('variantes') as $var) {
                StoreProductVariant::create([
                    'product_id' => $producto->id,
                    'variant_name' => $var['variant_name'],
                    'sku' => $var['sku'],
                    'price' => $var['price'] ?? $producto->sale_price,
                    'stock' => $var['stock'] ?? 0,
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('productos.show', $producto)->with('exito', 'Producto actualizado correctamente.');
    }

    public function destroy(StoreProduct $producto)
    {
        if ($producto->variants()->exists()) {
            return back()->with('error', 'No se puede eliminar un producto que tiene variantes asociadas.');
        }

        if ($producto->image) {
            Storage::disk('public')->delete($producto->image);
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('exito', 'Producto eliminado correctamente.');
    }

    public function buscarJson(Request $request)
    {
        $q = $request->input('q', '');

        $productos = StoreProduct::with('variants')
            ->where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get();

        return response()->json($productos);
    }
}

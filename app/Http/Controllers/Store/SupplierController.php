<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreSupplierRequest;
use App\Models\Store\StoreSupplier;

class SupplierController extends Controller
{
    public function index()
    {
        $proveedores = StoreSupplier::withCount('purchaseOrders')->orderBy('name')->paginate(10);

        return view('store.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('store.proveedores.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        StoreSupplier::create($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor creado correctamente.');
    }

    public function show(StoreSupplier $proveedor)
    {
        $proveedor->load('purchaseOrders');

        return view('store.proveedores.show', compact('proveedor'));
    }

    public function edit(StoreSupplier $proveedor)
    {
        return view('store.proveedores.edit', compact('proveedor'));
    }

    public function update(StoreSupplierRequest $request, StoreSupplier $proveedor)
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor actualizado correctamente.');
    }

    public function destroy(StoreSupplier $proveedor)
    {
        if ($proveedor->purchaseOrders()->exists()) {
            return back()->with('error', 'No se puede eliminar un proveedor que tiene órdenes de compra asociadas.');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor eliminado correctamente.');
    }
}

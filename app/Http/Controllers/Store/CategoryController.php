<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreCategoryRequest;
use App\Models\Store\StoreCategory;

class CategoryController extends Controller
{
    public function index()
    {
        $categorias = StoreCategory::withCount('products')->orderBy('name')->paginate(10);

        return view('store.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('store.categorias.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        StoreCategory::create($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'Categoría creada correctamente.');
    }

    public function edit(StoreCategory $categoria)
    {
        return view('store.categorias.edit', compact('categoria'));
    }

    public function update(StoreCategoryRequest $request, StoreCategory $categoria)
    {
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'Categoría actualizada correctamente.');
    }

    public function destroy(StoreCategory $categoria)
    {
        if ($categoria->products()->exists()) {
            return back()->with('error', 'No se puede eliminar una categoría que tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')->with('exito', 'Categoría eliminada correctamente.');
    }
}

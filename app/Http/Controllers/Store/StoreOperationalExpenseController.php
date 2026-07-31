<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StoreOperationalExpenseRequest;
use App\Models\Store\StoreOperationalExpense;
use Illuminate\Http\Request;

class StoreOperationalExpenseController extends Controller
{
    public function index(Request $request)
    {
        $categoria = $request->input('categoria');
        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');

        $gastos = StoreOperationalExpense::when($categoria, fn ($q) => $q->where('category', $categoria))
            ->when($fechaDesde, fn ($q) => $q->whereDate('expense_date', '>=', $fechaDesde))
            ->when($fechaHasta, fn ($q) => $q->whereDate('expense_date', '<=', $fechaHasta))
            ->orderBy('expense_date', 'desc')
            ->paginate(20);

        $categorias = StoreOperationalExpense::select('category')->distinct()->pluck('category');

        return view('store.gastos.index', compact('gastos', 'categorias', 'categoria', 'fechaDesde', 'fechaHasta'));
    }

    public function create()
    {
        return view('store.gastos.create');
    }

    public function store(StoreOperationalExpenseRequest $request)
    {
        StoreOperationalExpense::create($request->validated() + ['registered_by' => auth()->id()]);

        return redirect()->route('store.gastos.index')->with('exito', 'Gasto registrado correctamente.');
    }

    public function edit(StoreOperationalExpense $gasto)
    {
        return view('store.gastos.edit', compact('gasto'));
    }

    public function update(StoreOperationalExpenseRequest $request, StoreOperationalExpense $gasto)
    {
        $gasto->update($request->validated());

        return redirect()->route('store.gastos.index')->with('exito', 'Gasto actualizado.');
    }

    public function destroy(StoreOperationalExpense $gasto)
    {
        $gasto->delete();

        return redirect()->route('store.gastos.index')->with('exito', 'Gasto eliminado.');
    }
}

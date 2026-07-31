<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StoreOperationalExpenseRequest;
use App\Models\Academy\AcademyOperationalExpense;
use Illuminate\Http\Request;

class AcademyOperationalExpenseController extends Controller
{
    public function index(Request $request)
    {
        $categoria = $request->input('categoria');
        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');

        $gastos = AcademyOperationalExpense::when($categoria, fn ($q) => $q->where('category', $categoria))
            ->when($fechaDesde, fn ($q) => $q->whereDate('expense_date', '>=', $fechaDesde))
            ->when($fechaHasta, fn ($q) => $q->whereDate('expense_date', '<=', $fechaHasta))
            ->orderBy('expense_date', 'desc')
            ->paginate(20);

        $categorias = AcademyOperationalExpense::select('category')->distinct()->pluck('category');

        return view('academy.gastos.index', compact('gastos', 'categorias', 'categoria', 'fechaDesde', 'fechaHasta'));
    }

    public function create()
    {
        return view('academy.gastos.create');
    }

    public function store(StoreOperationalExpenseRequest $request)
    {
        AcademyOperationalExpense::create($request->validated() + ['registered_by' => auth()->id()]);

        return redirect()->route('academy.gastos.index')->with('exito', 'Gasto registrado correctamente.');
    }

    public function edit(AcademyOperationalExpense $gasto)
    {
        return view('academy.gastos.edit', compact('gasto'));
    }

    public function update(StoreOperationalExpenseRequest $request, AcademyOperationalExpense $gasto)
    {
        $gasto->update($request->validated());

        return redirect()->route('academy.gastos.index')->with('exito', 'Gasto actualizado.');
    }

    public function destroy(AcademyOperationalExpense $gasto)
    {
        $gasto->delete();

        return redirect()->route('academy.gastos.index')->with('exito', 'Gasto eliminado.');
    }
}

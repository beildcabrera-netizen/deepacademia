<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StoreCardRequest;
use App\Models\Core\Card;
use App\Models\Core\Person;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');

        $tarjetas = Card::with('person')
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->whereHas('person', function ($q) use ($busqueda) {
                    $q->where('first_name', 'like', "%{$busqueda}%")
                        ->orWhere('last_name', 'like', "%{$busqueda}%")
                        ->orWhere('ci_number', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('core.tarjetas.index', compact('tarjetas', 'busqueda'));
    }

    public function create()
    {
        $personasSinTarjeta = Person::whereDoesntHave('card')
            ->orderBy('last_name')
            ->get();

        return view('core.tarjetas.create', compact('personasSinTarjeta'));
    }

    public function store(StoreCardRequest $request)
    {
        $datos = $request->validated();
        $persona = Person::findOrFail($datos['person_id']);

        $codigoBarras = $persona->ci_number;

        if (empty($codigoBarras)) {
            $ultimoId = Card::max('id') ?? 0;
            $codigoBarras = 'ACAD-' . str_pad($ultimoId + 1, 6, '0', STR_PAD_LEFT);
        }

        $existente = Card::where('barcode', $codigoBarras)->first();
        if ($existente) {
            $codigoBarras = 'ACAD-' . substr(uniqid(), -8);
        }

        $tarjeta = Card::create([
            'person_id' => $datos['person_id'],
            'barcode' => $codigoBarras,
            'card_type' => $datos['card_type'],
            'printed_at' => now(),
            'is_active' => true,
        ]);

        return redirect()->route('tarjetas.show', $tarjeta)
            ->with('exito', 'Tarjeta generada e impresa correctamente.');
    }

    public function show(Card $tarjeta)
    {
        $tarjeta->load('person');

        return view('core.tarjetas.show', compact('tarjeta'));
    }

    public function reimprimir(Card $tarjeta)
    {
        $tarjeta->update([
            'printed_at' => now(),
            'reprinted_count' => $tarjeta->reprinted_count + 1,
        ]);

        return redirect()->route('tarjetas.show', $tarjeta)
            ->with('exito', 'Tarjeta reimpresa correctamente.');
    }

    public function destroy(Card $tarjeta)
    {
        $tarjeta->update(['is_active' => false]);

        return redirect()->route('tarjetas.index')
            ->with('exito', 'Tarjeta desactivada.');
    }
}

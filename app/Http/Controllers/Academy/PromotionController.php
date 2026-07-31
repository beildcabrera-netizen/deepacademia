<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StorePromotionRequest;
use App\Models\Academy\AcademyPlan;
use App\Models\Academy\AcademyPromotion;

class PromotionController extends Controller
{
    public function index()
    {
        $promociones = AcademyPromotion::with('plan')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('academy.promociones.index', compact('promociones'));
    }

    public function create()
    {
        $planes = AcademyPlan::where('is_active', true)->get();

        return view('academy.promociones.create', compact('planes'));
    }

    public function store(StorePromotionRequest $request)
    {
        $datos = $request->validated();
        $datos['created_by'] = auth()->id();

        AcademyPromotion::create($datos);

        return redirect()->route('promociones.index')->with('exito', 'Promoción creada correctamente.');
    }

    public function edit(AcademyPromotion $promocion)
    {
        $planes = AcademyPlan::where('is_active', true)->get();

        return view('academy.promociones.edit', compact('promocion', 'planes'));
    }

    public function update(StorePromotionRequest $request, AcademyPromotion $promocion)
    {
        $datos = $request->validated();
        $promocion->update($datos);

        return redirect()->route('promociones.index')->with('exito', 'Promoción actualizada.');
    }

    public function destroy(AcademyPromotion $promocion)
    {
        $promocion->update(['is_active' => false]);

        return redirect()->route('promociones.index')->with('exito', 'Promoción desactivada.');
    }
}

<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StorePlanRequest;
use App\Models\Academy\AcademyPlan;

class PlanController extends Controller
{
    public function index()
    {
        $planes = AcademyPlan::orderBy('type')->orderBy('name')->paginate(20);

        return view('academy.planes.index', compact('planes'));
    }

    public function create()
    {
        return view('academy.planes.create');
    }

    public function store(StorePlanRequest $request)
    {
        AcademyPlan::create($request->validated());

        return redirect()->route('planes.index')->with('exito', 'Plan creado correctamente.');
    }

    public function show(AcademyPlan $plan)
    {
        $plan->load('enrollments.student.person');

        return view('academy.planes.show', compact('plan'));
    }

    public function edit(AcademyPlan $plan)
    {
        return view('academy.planes.edit', compact('plan'));
    }

    public function update(StorePlanRequest $request, AcademyPlan $plan)
    {
        $plan->update($request->validated());

        return redirect()->route('planes.index')->with('exito', 'Plan actualizado correctamente.');
    }

    public function destroy(AcademyPlan $plan)
    {
        $plan->update(['is_active' => false]);

        return redirect()->route('planes.index')->with('exito', 'Plan desactivado.');
    }
}

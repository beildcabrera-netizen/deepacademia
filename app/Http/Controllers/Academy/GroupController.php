<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StoreGroupRequest;
use App\Models\Academy\AcademyGroup;
use App\Models\Core\Employee;

class GroupController extends Controller
{
    public function index()
    {
        $grupos = AcademyGroup::with('professor.person')
            ->withCount(['enrollments as activos' => fn($q) => $q->where('status', 'active')])
            ->orderBy('name')
            ->paginate(20);

        return view('academy.grupos.index', compact('grupos'));
    }

    public function create()
    {
        $profesores = $this->profesoresActivos();

        return view('academy.grupos.create', compact('profesores'));
    }

    public function store(StoreGroupRequest $request)
    {
        AcademyGroup::create($request->validated());

        return redirect()->route('grupos.index')->with('exito', 'Grupo creado correctamente.');
    }

    public function show(AcademyGroup $grupo)
    {
        $grupo->load(['professor.person', 'enrollments.student.person']);
        $ocupacion = $grupo->max_capacity > 0
            ? round(($grupo->enrollments->where('status', 'active')->count() / $grupo->max_capacity) * 100, 1)
            : 0;

        return view('academy.grupos.show', compact('grupo', 'ocupacion'));
    }

    public function edit(AcademyGroup $grupo)
    {
        $profesores = $this->profesoresActivos();

        return view('academy.grupos.edit', compact('grupo', 'profesores'));
    }

    public function update(StoreGroupRequest $request, AcademyGroup $grupo)
    {
        $grupo->update($request->validated());

        return redirect()->route('grupos.index')->with('exito', 'Grupo actualizado correctamente.');
    }

    public function destroy(AcademyGroup $grupo)
    {
        $grupo->update(['is_active' => false]);

        return redirect()->route('grupos.index')->with('exito', 'Grupo desactivado.');
    }

    private function profesoresActivos()
    {
        return Employee::whereHas('role', fn($q) => $q->whereIn('name', ['Profesor con Acceso', 'Admin']))
            ->with('person')
            ->where('is_active', true)
            ->get();
    }
}

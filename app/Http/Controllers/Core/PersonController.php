<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StorePersonRequest;
use App\Models\Core\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');

        $personas = Person::when($busqueda, function ($query) use ($busqueda) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('ci_number', 'like', "%{$busqueda}%")
                    ->orWhere('first_name', 'like', "%{$busqueda}%")
                    ->orWhere('last_name', 'like', "%{$busqueda}%")
                    ->orWhere('phone', 'like', "%{$busqueda}%");
            });
        })
            ->with(['employee.role', 'student', 'card'])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(20);

        return view('core.personas.index', compact('personas', 'busqueda'));
    }

    public function create()
    {
        return view('core.personas.create');
    }

    public function store(StorePersonRequest $request)
    {
        $persona = Person::create($request->validated());

        return redirect()->route('personas.show', $persona)
            ->with('exito', 'Persona registrada correctamente.');
    }

    public function show(Person $persona)
    {
        $persona->load(['employee.role', 'student.enrollments.group', 'card']);

        return view('core.personas.show', compact('persona'));
    }

    public function edit(Person $persona)
    {
        return view('core.personas.edit', compact('persona'));
    }

    public function update(StorePersonRequest $request, Person $persona)
    {
        $persona->update($request->validated());

        return redirect()->route('personas.show', $persona)
            ->with('exito', 'Datos actualizados correctamente.');
    }

    public function buscarJson(Request $request)
    {
        $termino = $request->input('q');

        $personas = Person::where('ci_number', 'like', "%{$termino}%")
            ->orWhere('first_name', 'like', "%{$termino}%")
            ->orWhere('last_name', 'like', "%{$termino}%")
            ->orWhere('phone', 'like', "%{$termino}%")
            ->limit(10)
            ->get(['id', 'ci_number', 'first_name', 'last_name', 'phone', 'whatsapp_phone']);

        return response()->json($personas);
    }
}

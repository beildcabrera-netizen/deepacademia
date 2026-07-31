<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StoreStudentRequest;
use App\Models\Core\Person;
use App\Models\Core\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');

        $alumnos = Student::with(['person', 'enrollments.group'])
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->whereHas('person', function ($q) use ($busqueda) {
                    $q->where('first_name', 'like', "%{$busqueda}%")
                        ->orWhere('last_name', 'like', "%{$busqueda}%")
                        ->orWhere('ci_number', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('core.alumnos.index', compact('alumnos', 'busqueda'));
    }

    public function create()
    {
        $personasSinAlumno = Person::whereDoesntHave('student')
            ->orderBy('last_name')
            ->get();

        return view('core.alumnos.create', compact('personasSinAlumno'));
    }

    public function store(StoreStudentRequest $request)
    {
        $alumno = Student::create($request->validated());

        return redirect()->route('alumnos.show', $alumno)
            ->with('exito', 'Alumno registrado correctamente.');
    }

    public function show(Student $alumno)
    {
        $alumno->load(['person', 'enrollments.group.plan', 'enrollments.payments', 'attendances']);

        $antiguedadMeses = $alumno->enrollment_date
            ? $alumno->enrollment_date->diffInMonths(now())
            : 0;

        return view('core.alumnos.show', compact('alumno', 'antiguedadMeses'));
    }

    public function edit(Student $alumno)
    {
        return view('core.alumnos.edit', compact('alumno'));
    }

    public function update(StoreStudentRequest $request, Student $alumno)
    {
        $alumno->update($request->validated());

        return redirect()->route('alumnos.show', $alumno)
            ->with('exito', 'Datos del alumno actualizados.');
    }
}

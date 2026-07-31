<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StoreFreezeRequest;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyFreeze;
use Carbon\Carbon;

class FreezeController extends Controller
{
    public function index()
    {
        $congelaciones = AcademyFreeze::with(['enrollment.student.person', 'approvedBy.person'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('academy.congelaciones.index', compact('congelaciones'));
    }

    public function create(AcademyEnrollment $inscripcion)
    {
        $inscripcion->load('student.person', 'plan');

        return view('academy.congelaciones.create', compact('inscripcion'));
    }

    public function store(StoreFreezeRequest $request)
    {
        $datos = $request->validated();
        $inscripcion = AcademyEnrollment::findOrFail($datos['enrollment_id']);

        // Validar retroactividad (R16)
        $hoy = Carbon::today();
        $fechaInicio = Carbon::parse($datos['start_date']);
        $fechaFin = Carbon::parse($datos['end_date']);

        $esRetroactiva = $fechaInicio->lt($hoy);

        if ($esRetroactiva) {
            // La fecha fin no puede ser posterior a hoy
            if ($fechaFin->gt($hoy)) {
                return back()->withErrors(['end_date' => 'En congelaciones retroactivas, la fecha fin no puede ser posterior a hoy.'])
                    ->withInput();
            }

            // La nota ya es requerida por el StoreFreezeRequest
        }

        $diasAprobados = (int) $datos['days_approved'];

        // Extender fecha de vencimiento
        $nuevaFechaFin = Carbon::parse($inscripcion->end_date)->addDays($diasAprobados);

        $congelacion = AcademyFreeze::create([
            'enrollment_id' => $datos['enrollment_id'],
            'start_date' => $datos['start_date'],
            'end_date' => $datos['end_date'],
            'days_requested' => $datos['days_requested'],
            'days_approved' => $diasAprobados,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'status' => $fechaFin->gte($hoy) ? 'active' : 'completed',
            'notes' => $datos['notes'],
        ]);

        // Actualizar inscripción
        $inscripcion->update([
            'end_date' => $nuevaFechaFin,
            'status' => 'frozen',
        ]);

        return redirect()->route('inscripciones.show', $inscripcion)
            ->with('exito', 'Congelación aprobada. Se extendió la fecha de vencimiento en ' . $diasAprobados . ' días.');
    }

    public function reactivar(AcademyFreeze $congelacion)
    {
        $inscripcion = $congelacion->enrollment;

        $congelacion->update(['status' => 'completed']);

        // Verificar si hay otras congelaciones activas
        $tieneOtrasActivas = AcademyFreeze::where('enrollment_id', $inscripcion->id)
            ->where('status', 'active')
            ->exists();

        if (!$tieneOtrasActivas) {
            $inscripcion->update(['status' => 'active']);
        }

        return redirect()->route('inscripciones.show', $inscripcion)
            ->with('exito', 'Alumno reactivado correctamente.');
    }
}

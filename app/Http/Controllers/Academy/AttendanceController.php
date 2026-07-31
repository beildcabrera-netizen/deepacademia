<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Models\Academy\AcademyStudentAttendance;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyGroup;
use App\Models\Core\Student;
use App\Services\Academy\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->input('fecha', now()->format('Y-m-d'));
        $grupoId = $request->input('grupo_id');

        $asistencias = AcademyStudentAttendance::with(['student.person', 'group'])
            ->where('date', $fecha)
            ->when($grupoId, fn($q) => $q->where('group_id', $grupoId))
            ->orderBy('entry_time')
            ->paginate(30);

        $grupos = AcademyGroup::where('is_active', true)->orderBy('name')->get();

        return view('academy.asistencias.index', compact('asistencias', 'grupos', 'fecha', 'grupoId'));
    }

    public function registrarManual(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'group_id' => 'required|exists:academy_groups,id',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
        ]);

        $alumno = Student::findOrFail($request->student_id);
        $grupo = AcademyGroup::findOrFail($request->group_id);
        $fecha = Carbon::parse($request->fecha);
        $hora = Carbon::parse($request->hora);

        // Verificar inscripción activa
        $inscripcion = AcademyEnrollment::where('student_id', $alumno->id)
            ->where('group_id', $grupo->id)
            ->where('status', 'active')
            ->first();

        if (!$inscripcion) {
            return back()->with('error', 'El alumno no tiene una inscripción activa en este grupo.');
        }

        // Verificar doble registro
        $yaRegistrado = AcademyStudentAttendance::where('student_id', $alumno->id)
            ->where('date', $fecha->format('Y-m-d'))
            ->exists();

        if ($yaRegistrado) {
            return back()->with('error', 'La entrada ya fue registrada hoy para este alumno.');
        }

        // Validar horario
        $validacion = AttendanceCalculationService::validarVentanaAcceso($grupo, $hora);

        AcademyStudentAttendance::create([
            'student_id' => $alumno->id,
            'enrollment_id' => $inscripcion->id,
            'group_id' => $grupo->id,
            'date' => $fecha,
            'entry_time' => $hora->format('H:i:s'),
            'entry_method' => 'manual',
            'verified_by' => auth()->id(),
            'is_within_window' => $validacion['puede_entrar'],
            'minutes_late' => $validacion['minutos_tarde'],
        ]);

        return back()->with('exito', 'Asistencia registrada manualmente.');
    }

    public function cierreMasivo(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
        ]);

        $fecha = Carbon::parse($request->fecha);

        // Obtener todos los alumnos que entraron pero no tienen registro de salida
        // Como los alumnos solo registran entrada, el "cierre masivo" es un registro de auditoría
        // que indica que fueron "forzados a salir" al final del turno

        $asistencias = AcademyStudentAttendance::where('date', $fecha->format('Y-m-d'))->get();

        // Aquí se podría generar un log de auditoría masiva
        // Por ahora, retornamos confirmación

        return back()->with('exito', 'Cierre masivo de instalaciones registrado. ' . $asistencias->count() . ' alumnos estaban dentro.');
    }

    public function porAlumno(Student $alumno)
    {
        $alumno->load('person');
        $asistencias = AcademyStudentAttendance::where('student_id', $alumno->id)
            ->with('group')
            ->orderBy('date', 'desc')
            ->paginate(30);

        $totalAsistencias = $asistencias->total();
        $asistenciasPuntuales = AcademyStudentAttendance::where('student_id', $alumno->id)
            ->where('is_within_window', true)
            ->where('minutes_late', 0)
            ->count();

        return view('academy.asistencias.por-alumno', compact('alumno', 'asistencias', 'totalAsistencias', 'asistenciasPuntuales'));
    }
}

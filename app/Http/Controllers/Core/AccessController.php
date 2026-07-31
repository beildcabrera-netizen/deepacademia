<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyStudentAttendance;
use App\Models\Core\Card;
use App\Models\Core\Employee;
use App\Models\Core\Student;
use App\Services\Academy\AttendanceCalculationService;
use App\Services\Core\StaffAttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AccessController extends Controller
{
    public function validar(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|max:50',
            'source' => 'nullable|string|in:reader,manual',
        ]);

        $codigo = $request->input('barcode');

        $tarjeta = Card::where('barcode', $codigo)
            ->where('is_active', true)
            ->with('person')
            ->first();

        if (!$tarjeta || !$tarjeta->person) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'name' => 'Tarjeta No Encontrada',
                'message' => 'El código de barras no está registrado en el sistema.',
                'sound' => 'error.wav',
            ]);
        }

        $persona = $tarjeta->person;

        $empleado = Employee::where('person_id', $persona->id)
            ->where('is_active', true)
            ->with('role', 'person')
            ->first();

        if ($empleado) {
            $metodo = $request->input('source') === 'manual' ? 'manual' : 'barcode';

            $resultado = StaffAttendanceService::procesarEscaneoEmpleado(
                $empleado,
                $metodo
            );

            return response()->json($resultado);
        }

        $alumno = Student::where('person_id', $persona->id)
            ->where('is_active', true)
            ->first();

        if ($alumno) {
            return $this->procesarAlumno($alumno, $persona);
        }

        return response()->json([
            'success' => false,
            'type' => 'error',
            'name' => $persona->full_name,
            'message' => 'La persona no tiene un rol activo como empleado ni alumno.',
            'sound' => 'error.wav',
        ]);
    }

    private function procesarAlumno(Student $alumno, $persona)
    {
        $hoy = Carbon::today();
        $ahora = Carbon::now();

        $inscripcion = AcademyEnrollment::where('student_id', $alumno->id)
            ->where('status', 'active')
            ->with('group')
            ->first();

        if (!$inscripcion || !$inscripcion->group) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'name' => $persona->full_name,
                'message' => 'El alumno no tiene una inscripción activa con grupo asignado.',
                'sound' => 'error.wav',
            ]);
        }

        $grupo = $inscripcion->group;

        if (!AttendanceCalculationService::esDiaDeClase($grupo, $hoy)) {
            return response()->json([
                'success' => false,
                'type' => 'warning',
                'name' => $persona->full_name,
                'message' => 'Hoy no es día de clase para este alumno.',
                'sound' => 'error.wav',
                'additional_info' => ['group' => $grupo->name],
            ]);
        }

        $validacion = AttendanceCalculationService::validarVentanaAcceso($grupo, $ahora);

        if (!$validacion['puede_entrar']) {
            return response()->json([
                'success' => false,
                'type' => 'warning',
                'name' => $persona->full_name,
                'message' => 'Fuera del horario permitido. Horario: '
                    . $grupo->schedule_start->format('H:i') . ' - ' . $grupo->schedule_end->format('H:i'),
                'sound' => 'error.wav',
                'additional_info' => ['group' => $grupo->name],
            ]);
        }

        $yaRegistrado = AcademyStudentAttendance::where('student_id', $alumno->id)
            ->where('date', $hoy)
            ->exists();

        if ($yaRegistrado) {
            return response()->json([
                'success' => false,
                'type' => 'warning',
                'name' => $persona->full_name,
                'message' => 'La entrada ya fue registrada hoy.',
                'sound' => 'warning.wav',
                'additional_info' => ['group' => $grupo->name],
            ]);
        }

        AcademyStudentAttendance::create([
            'student_id' => $alumno->id,
            'enrollment_id' => $inscripcion->id,
            'group_id' => $grupo->id,
            'date' => $hoy,
            'entry_time' => $ahora->format('H:i:s'),
            'entry_method' => 'barcode',
            'verified_by' => auth()->id(),
            'is_within_window' => $validacion['puede_entrar'],
            'minutes_late' => $validacion['minutos_tarde'],
        ]);

        $mensaje = 'Entrada registrada correctamente.';
        if ($validacion['minutos_tarde'] > 0) {
            $mensaje .= ' (Tarde: ' . $validacion['minutos_tarde'] . ' min)';
        }

        return response()->json([
            'success' => true,
            'type' => 'student',
            'name' => $persona->full_name,
            'role' => 'Alumno',
            'message' => $mensaje,
            'sound' => 'success.wav',
            'additional_info' => [
                'enrollment_status' => 'active',
                'group' => $grupo->name,
                'minutes_late' => $validacion['minutos_tarde'],
            ],
        ]);
    }
}

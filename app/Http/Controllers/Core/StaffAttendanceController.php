<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\Employee;
use App\Models\Core\Person;
use App\Models\Core\StaffAttendance;
use App\Services\Core\StaffAttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StaffAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->input('fecha', Carbon::today()->toDateString());
        $empleadoId = $request->input('empleado_id');

        $asistencias = StaffAttendance::with(['employee.person', 'employee.role'])
            ->when($fecha, fn ($q) => $q->whereDate('date', $fecha))
            ->when($empleadoId, fn ($q) => $q->where('employee_id', $empleadoId))
            ->orderBy('date', 'desc')
            ->orderBy('entry_time')
            ->paginate(30);

        $empleados = Employee::where('is_active', true)
            ->where('attendance_required', true)
            ->with('person')
            ->orderBy('person_id')
            ->get();

        return view('core.asistencias.empleados.index', compact('asistencias', 'empleados', 'fecha', 'empleadoId'));
    }

    public function create(Request $request)
    {
        $personaId = $request->input('persona_id');
        $persona = null;
        if ($personaId) {
            $persona = Person::with('employee.role')->find($personaId);
        }

        return view('core.asistencias.empleados.manual', compact('persona'));
    }

    public function buscarPersona(Request $request)
    {
        $termino = $request->input('q');

        $personas = Person::where(function ($q) use ($termino) {
            $q->where('ci_number', 'like', "%{$termino}%")
                ->orWhere('first_name', 'like', "%{$termino}%")
                ->orWhere('last_name', 'like', "%{$termino}%")
                ->orWhere('phone', 'like', "%{$termino}%");
        })
        ->whereHas('employee', fn ($q) => $q->where('is_active', true))
        ->with('employee.role')
        ->limit(10)
        ->get(['id', 'ci_number', 'first_name', 'last_name', 'phone', 'whatsapp_phone']);

        return response()->json($personas);
    }

    public function registrarManual(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'tipo' => 'required|in:entry,exit,pause,resume',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
        ]);

        $persona = Person::findOrFail($request->person_id);
        $empleado = $persona->employee;

        if (!$empleado || !$empleado->is_active) {
            return back()->with('error', 'La persona no es un empleado activo.');
        }

        $fecha = Carbon::parse($request->fecha);
        $hora = Carbon::parse($request->hora);
        $momento = Carbon::parse($request->fecha . ' ' . $request->hora);
        $tipo = $request->tipo;

        $resultado = null;

        switch ($tipo) {
            case 'entry':
                $asistencia = StaffAttendance::where('employee_id', $empleado->id)
                    ->where('date', $fecha->toDateString())
                    ->where('status', 'paused')
                    ->first();

                if ($asistencia) {
                    $resultado = StaffAttendanceService::reanudarJornada($asistencia, $hora);
                } else {
                    $resultado = StaffAttendanceService::procesarEscaneoEmpleado($empleado, 'manual', $momento);
                }
                break;

            case 'exit':
                $asistencia = StaffAttendance::where('employee_id', $empleado->id)
                    ->where('date', $fecha->toDateString())
                    ->whereIn('status', ['inside', 'paused'])
                    ->first();

                if (!$asistencia) {
                    return back()->with('error', 'No hay jornada activa para cerrar.');
                }

                $asistencia->exit_time = $hora->format('H:i:s');
                $asistencia->exit_method = 'manual';
                $asistencia->exit_verified_by = auth()->id();

                $minutosBrutos = Carbon::parse($asistencia->entry_time)->diffInMinutes($hora);
                $rawHours = ($minutosBrutos - ($asistencia->total_pause_minutes ?? 0)) / 60;
                $politica = $empleado->salary_type === 'hourly' ? 'profesor_hora' : 'personal_fijo';
                $payableHours = StaffAttendanceService::calcularHorasPagar($asistencia, $rawHours, $politica);

                $asistencia->raw_hours = round($rawHours, 2);
                $asistencia->payable_hours = $payableHours;
                $asistencia->status = 'completed';
                $asistencia->save();

                $resultado = [
                    'success' => true,
                    'message' => 'Salida registrada manualmente. Horas: ' . number_format($payableHours, 2),
                ];
                break;

            case 'pause':
                $asistencia = StaffAttendance::where('employee_id', $empleado->id)
                    ->where('date', $fecha->toDateString())
                    ->where('status', 'inside')
                    ->first();

                if (!$asistencia) {
                    return back()->with('error', 'No hay jornada activa para pausar.');
                }

                $asistencia->update([
                    'status' => 'paused',
                    'paused_at' => $hora->format('H:i:s'),
                ]);
                $resultado = ['success' => true, 'message' => 'Jornada en pausa'];
                break;

            case 'resume':
                $asistencia = StaffAttendance::where('employee_id', $empleado->id)
                    ->where('date', $fecha->toDateString())
                    ->where('status', 'paused')
                    ->first();

                if (!$asistencia) {
                    return back()->with('error', 'No hay jornada en pausa para reanudar.');
                }

                $resultado = StaffAttendanceService::reanudarJornada($asistencia, $hora);
                break;
        }

        if ($resultado && $resultado['success']) {
            return redirect()->route('asistencias.empleados.index')
                ->with('exito', $resultado['message']);
        }

        return back()->with('error', 'Error al registrar la asistencia.');
    }

    public function historial(Employee $empleado)
    {
        $empleado->load('person', 'role');
        $asistencias = StaffAttendance::where('employee_id', $empleado->id)
            ->orderBy('date', 'desc')
            ->orderBy('entry_time')
            ->paginate(30);

        $totalHoras = StaffAttendance::where('employee_id', $empleado->id)
            ->where('status', 'completed')
            ->sum('payable_hours');

        return view('core.asistencias.empleados.historial', compact('empleado', 'asistencias', 'totalHoras'));
    }
}

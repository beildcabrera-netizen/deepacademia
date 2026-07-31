<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StoreEnrollmentRequest;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyGroup;
use App\Models\Academy\AcademyGroupChange;
use App\Models\Academy\AcademyPlan;
use App\Models\Academy\AcademyPayment;
use App\Models\Academy\AcademyPromotion;
use App\Models\Core\Card;
use App\Models\Core\CashSession;
use App\Models\Core\Student;
use App\Services\Academy\AttendanceCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');

        $inscripciones = AcademyEnrollment::with(['student.person', 'group', 'plan'])
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->whereHas('student.person', function ($q) use ($busqueda) {
                    $q->where('first_name', 'like', "%{$busqueda}%")
                        ->orWhere('last_name', 'like', "%{$busqueda}%")
                        ->orWhere('ci_number', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('academy.inscripciones.index', compact('inscripciones', 'busqueda'));
    }

    /**
     * Wizard de Inscripción - Paso 1: Seleccionar Alumno
     */
    public function wizardPaso1(Request $request)
    {
        $alumnoId = $request->input('alumno_id');
        $alumno = $alumnoId ? Student::with('person')->find($alumnoId) : null;

        $alumnos = Student::with('person')
            ->where('is_active', true)
            ->whereDoesntHave('enrollments', fn($q) => $q->where('status', 'active'))
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return view('academy.inscripciones.wizard-paso1', compact('alumnos', 'alumno'));
    }

    /**
     * Wizard - Paso 2: Seleccionar Plan y Grupo
     */
    public function wizardPaso2(Request $request)
    {
        $alumnoId = $request->input('alumno_id');
        $alumno = Student::with('person')->findOrFail($alumnoId);

        $planes = AcademyPlan::where('is_active', true)->get();
        $grupos = AcademyGroup::where('is_active', true)
            ->with('professor.person')
            ->withCount(['enrollments as activos' => fn($q) => $q->where('status', 'active')])
            ->get();

        return view('academy.inscripciones.wizard-paso2', compact('alumno', 'planes', 'grupos'));
    }

    /**
     * Wizard - Paso 3: Pago
     */
    public function wizardPaso3(Request $request)
    {
        $alumnoId = $request->input('alumno_id');
        $planId = $request->input('plan_id');
        $grupoId = $request->input('group_id');

        $alumno = Student::with('person')->findOrFail($alumnoId);
        $plan = AcademyPlan::findOrFail($planId);
        $grupo = AcademyGroup::with('professor.person')->findOrFail($grupoId);

        // Verificar cupo
        $inscritos = AcademyEnrollment::where('group_id', $grupoId)
            ->where('status', 'active')
            ->count();

        if ($inscritos >= $grupo->max_capacity) {
            return redirect()->back()->with('error', 'El grupo seleccionado ya no tiene cupos disponibles.');
        }

        // Verificar que no tenga inscripción activa
        $tieneActiva = AcademyEnrollment::where('student_id', $alumnoId)
            ->where('status', 'active')
            ->exists();

        if ($tieneActiva) {
            return redirect()->back()->with('error', 'El alumno ya tiene una inscripción activa.');
        }

        // Verificar sesión de caja abierta
        $sesionCaja = CashSession::where('status', 'open')->first();
        if (!$sesionCaja) {
            return redirect()->route('caja.apertura')->with('error', 'Debes abrir una sesión de caja primero.');
        }

        // Promociones activas
        $promociones = AcademyPromotion::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        return view('academy.inscripciones.wizard-paso3', compact(
            'alumno', 'plan', 'grupo', 'inscritos', 'sesionCaja', 'promociones'
        ));
    }

    /**
     * Wizard - Paso 4: Confirmar e Imprimir Tarjeta
     */
    public function wizardConfirmar(StoreEnrollmentRequest $request)
    {
        $datos = $request->validated();

        return DB::transaction(function () use ($datos) {
            $plan = AcademyPlan::findOrFail($datos['plan_id']);
            $grupo = AcademyGroup::findOrFail($datos['group_id']);
            $alumno = Student::findOrFail($datos['student_id']);

            $fechaInicio = now();
            $fechaFin = AttendanceCalculationService::calcularFechaVencimiento($fechaInicio, $plan->duration_days);

            // Crear inscripción
            $inscripcion = AcademyEnrollment::create([
                'student_id' => $datos['student_id'],
                'group_id' => $datos['group_id'],
                'plan_id' => $datos['plan_id'],
                'start_date' => $fechaInicio,
                'end_date' => $fechaFin,
                'original_end_date' => $fechaFin,
                'price_paid' => $datos['price_paid'],
                'status' => 'active',
            ]);

            // Registrar pago
            $sesionCaja = CashSession::where('status', 'open')->firstOrFail();

            $montoFinal = $datos['price_paid'];
            $promocionAplicada = null;

            if (!empty($datos['promotion_id'])) {
                $promocion = AcademyPromotion::find($datos['promotion_id']);
                if ($promocion) {
                    $promocionAplicada = $promocion;
                    if ($promocion->type === 'percentage') {
                        $montoFinal = $datos['price_paid'] * (1 - ($promocion->value / 100));
                    } elseif ($promocion->type === 'fixed_amount') {
                        $montoFinal = max(0, $datos['price_paid'] - $promocion->value);
                    }
                    $promocion->increment('uses_count');
                }
            }

            AcademyPayment::create([
                'cash_session_id' => $sesionCaja->id,
                'enrollment_id' => $inscripcion->id,
                'student_id' => $datos['student_id'],
                'amount' => round($montoFinal, 2),
                'payment_method' => $datos['payment_method'],
                'promotion_id' => $datos['promotion_id'] ?? null,
                'registered_by' => auth()->id(),
                'receipt_number' => 'REC-' . strtoupper(uniqid()),
            ]);

            // Generar tarjeta si no tiene
            $tarjeta = Card::where('person_id', $alumno->person_id)->first();
            if (!$tarjeta) {
                $codigo = $alumno->person?->ci_number ?: 'ACAD-' . str_pad($alumno->id, 6, '0', STR_PAD_LEFT);
                Card::create([
                    'person_id' => $alumno->person_id,
                    'barcode' => $codigo,
                    'card_type' => 'student',
                    'printed_at' => now(),
                    'is_active' => true,
                ]);
            }

            return redirect()->route('inscripciones.wizard-completado', [
                'inscripcion' => $inscripcion,
            ])->with('exito', 'Inscripción completada exitosamente.');
        });
    }

    public function wizardCompletado(AcademyEnrollment $inscripcion)
    {
        $inscripcion->load(['student.person', 'group', 'plan', 'payments']);

        return view('academy.inscripciones.wizard-completado', compact('inscripcion'));
    }

    public function show(AcademyEnrollment $inscripcion)
    {
        $inscripcion->load(['student.person', 'group.professor.person', 'plan', 'payments', 'freezes']);

        return view('academy.inscripciones.show', compact('inscripcion'));
    }

    public function cambiarGrupo(Request $request, AcademyEnrollment $inscripcion)
    {
        $request->validate([
            'nuevo_group_id' => 'required|exists:academy_groups,id',
            'reason' => 'nullable|string',
        ]);

        $grupoAnterior = $inscripcion->group_id;
        $grupoNuevo = AcademyGroup::findOrFail($request->nuevo_group_id);

        // Validar cupo
        $inscritos = AcademyEnrollment::where('group_id', $grupoNuevo->id)
            ->where('status', 'active')
            ->count();

        if ($inscritos >= $grupoNuevo->max_capacity) {
            return back()->with('error', 'El grupo destino no tiene cupo disponible.');
        }

        // Validar que no se cruce con otros grupos del alumno
        // (simplificado - en producción verificar superposición de horarios)

        DB::transaction(function () use ($inscripcion, $grupoAnterior, $grupoNuevo, $request) {
            $inscripcion->update(['group_id' => $grupoNuevo->id]);

            AcademyGroupChange::create([
                'enrollment_id' => $inscripcion->id,
                'from_group_id' => $grupoAnterior,
                'to_group_id' => $grupoNuevo->id,
                'changed_at' => now(),
                'reason' => $request->input('reason', 'Cambio de grupo'),
                'changed_by' => auth()->id(),
            ]);
        });

        return redirect()->route('inscripciones.show', $inscripcion)
            ->with('exito', 'Cambio de grupo realizado correctamente.');
    }

    public function cambiarPlan(Request $request, AcademyEnrollment $inscripcion)
    {
        $request->validate([
            'nuevo_plan_id' => 'required|exists:academy_plans,id',
        ]);

        $planNuevo = AcademyPlan::findOrFail($request->nuevo_plan_id);

        DB::transaction(function () use ($inscripcion, $planNuevo) {
            // Cerrar inscripción actual
            $inscripcion->update(['status' => 'completed']);

            // Crear nueva inscripción con el nuevo plan
            $fechaInicio = now();
            $fechaFin = AttendanceCalculationService::calcularFechaVencimiento($fechaInicio, $planNuevo->duration_days);

            AcademyEnrollment::create([
                'student_id' => $inscripcion->student_id,
                'group_id' => $inscripcion->group_id,
                'plan_id' => $planNuevo->id,
                'start_date' => $fechaInicio,
                'end_date' => $fechaFin,
                'original_end_date' => $fechaFin,
                'price_paid' => $planNuevo->price,
                'status' => 'active',
            ]);
        });

        return redirect()->route('alumnos.show', $inscripcion->student_id)
            ->with('exito', 'Plan cambiado. Se cerró la inscripción anterior y se creó una nueva.');
    }
}

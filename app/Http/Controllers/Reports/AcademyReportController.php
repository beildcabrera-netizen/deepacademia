<?php

namespace App\Http\Controllers\Reports;

use App\Exports\AcademyReportExport;
use App\Http\Controllers\Controller;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyGroup;
use App\Models\Academy\AcademyPayment;
use App\Models\Academy\AcademyPlan;
use App\Models\Academy\AcademyStudentAttendance;
use App\Models\Core\Employee;
use App\Models\Core\PayrollRecord;
use App\Models\Core\Student;
use App\Support\CsvExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AcademyReportController extends Controller
{
    public function ingresos(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', Carbon::now()->endOfMonth()->toDateString());
        $planId = $request->input('plan_id');
        $grupoId = $request->input('grupo_id');

        $fin = Carbon::parse($fechaFin)->endOfDay();

        $query = AcademyPayment::with(['student.person', 'enrollment.plan', 'promotion'])
            ->whereBetween('created_at', [$fechaInicio, $fin]);

        if ($planId) {
            $query->whereHas('enrollment', fn ($q) => $q->where('plan_id', $planId));
        }
        if ($grupoId) {
            $query->whereHas('enrollment', fn ($q) => $q->where('group_id', $grupoId));
        }

        $pagos = $query->orderBy('created_at', 'desc')->get();
        $totalIngresos = $pagos->sum('amount');
        $totalDescuentos = $pagos->sum(function ($p) {
            return $p->promotion ? (($p->enrollment?->plan?->price ?? 0) - $p->amount) : 0;
        });

        $dataChart = $pagos->groupBy(fn ($p) => Carbon::parse($p->created_at)->format('Y-m'))
            ->map(fn ($items) => $items->sum('amount'));

        $planes = AcademyPlan::where('is_active', true)->get();
        $grupos = AcademyGroup::where('is_active', true)->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('ingresos_academy.csv', ['Fecha', 'Alumno', 'Plan', 'Monto', 'Promoción', 'Método'], $pagos, fn ($p) => [
                $p->created_at?->format('d/m/Y'),
                $p->student?->person?->full_name,
                $p->enrollment?->plan?->name,
                (float) $p->amount,
                $p->promotion?->name ?? 'Sin promoción',
                $p->payment_method,
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($pagos, 'ingresos'), 'ingresos_academy.xlsx');
        }

        if ($export === 'pdf') {
            $pdf = Pdf::loadView('reports.academy.ingresos-pdf', compact('pagos', 'totalIngresos', 'totalDescuentos', 'fechaInicio', 'fechaFin'));

            return $pdf->download('ingresos_academy.pdf');
        }

        return view('reports.academy.ingresos', compact('pagos', 'totalIngresos', 'totalDescuentos', 'dataChart', 'fechaInicio', 'fechaFin', 'planes', 'grupos', 'planId', 'grupoId'));
    }

    public function alumnos(Request $request)
    {
        $estado = $request->input('estado', 'activos');

        $alumnos = Student::with('person', 'enrollments.group')
            ->when($estado === 'activos', fn ($q) => $q->where('is_active', true))
            ->when($estado === 'inactivos', fn ($q) => $q->where('is_active', false))
            ->orderBy('created_at', 'desc')
            ->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('alumnos.csv', ['Nombre', 'CI', 'Teléfono', 'Tutor', 'Grupo', 'Estado'], $alumnos, fn ($a) => [
                $a->person?->full_name,
                $a->person?->ci_number,
                $a->person?->phone ?? $a->person?->whatsapp_phone,
                $a->tutor_name ?? '',
                $a->enrollments->first()?->group?->name ?? '',
                $a->is_active ? 'Activo' : 'Inactivo',
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($alumnos, 'alumnos'), 'alumnos.xlsx');
        }

        if ($export === 'pdf') {
            $pdf = Pdf::loadView('reports.academy.alumnos-pdf', compact('alumnos', 'estado'));

            return $pdf->download('alumnos.pdf');
        }

        return view('reports.academy.alumnos', compact('alumnos', 'estado'));
    }

    public function asistencia(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', Carbon::now()->endOfMonth()->toDateString());
        $grupoId = $request->input('grupo_id');

        $query = AcademyStudentAttendance::with(['student.person', 'group'])
            ->whereBetween('date', [$fechaInicio, $fechaFin]);

        if ($grupoId) {
            $query->where('group_id', $grupoId);
        }

        $asistencias = $query->orderBy('date')->orderBy('entry_time')->get();

        $grupos = AcademyGroup::where('is_active', true)->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('asistencia_academy.csv', ['Fecha', 'Alumno', 'Grupo', 'Entrada', 'Puntual'], $asistencias, fn ($a) => [
                $a->date?->format('d/m/Y'),
                $a->student?->person?->full_name,
                $a->group?->name,
                $a->entry_time,
                $a->is_within_window ? 'Sí' : 'No',
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($asistencias, 'asistencia'), 'asistencia_academy.xlsx');
        }

        if ($export === 'pdf') {
            $pdf = Pdf::loadView('reports.academy.asistencia-pdf', compact('asistencias', 'fechaInicio', 'fechaFin'));

            return $pdf->download('asistencia_academy.pdf');
        }

        return view('reports.academy.asistencia', compact('asistencias', 'fechaInicio', 'fechaFin', 'grupos', 'grupoId'));
    }

    public function morosos(Request $request)
    {
        $hoy = Carbon::today();

        $morosos = AcademyEnrollment::where('status', 'active')
            ->where('end_date', '<', $hoy)
            ->with(['student.person', 'plan', 'group'])
            ->get()
            ->map(function ($ins) use ($hoy) {
                return [
                    'student'   => $ins->student?->person?->full_name,
                    'plan'      => $ins->plan?->name,
                    'group'     => $ins->group?->name ?? 'Sin grupo',
                    'dias_mora' => abs($hoy->diffInDays($ins->end_date)),
                    'monto'     => $ins->plan?->price ?? 0,
                ];
            });

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('morosos.csv', ['Alumno', 'Plan', 'Grupo', 'Días Mora', 'Monto Adeudado'], $morosos, fn ($m) => [
                $m['student'],
                $m['plan'],
                $m['group'],
                $m['dias_mora'],
                (float) $m['monto'],
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($morosos, 'morosos'), 'morosos.xlsx');
        }

        return view('reports.academy.morosos', compact('morosos'));
    }

    public function ocupacionGrupos(Request $request)
    {
        $grupos = AcademyGroup::where('is_active', true)
            ->withCount(['enrollments as activos' => fn ($q) => $q->where('status', 'active')])
            ->with('professor.person')
            ->get()
            ->map(function ($g) {
                $ocupacion = $g->max_capacity > 0 ? round(($g->activos / $g->max_capacity) * 100, 1) : 0;

                return [
                    'id'        => $g->id,
                    'name'      => $g->name,
                    'capacidad' => $g->max_capacity,
                    'inscritos' => $g->activos,
                    'ocupacion' => $ocupacion,
                    'profesor'  => $g->professor?->person?->full_name ?? 'Sin asignar',
                ];
            });

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('ocupacion_grupos.csv', ['Grupo', 'Capacidad', 'Inscritos', 'Ocupación %', 'Profesor'], $grupos, fn ($g) => [
                $g['name'],
                $g['capacidad'],
                $g['inscritos'],
                $g['ocupacion'],
                $g['profesor'],
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($grupos, 'ocupacion'), 'ocupacion_grupos.xlsx');
        }

        return view('reports.academy.ocupacion', compact('grupos'));
    }

    public function payroll(Request $request)
    {
        $empleadoId = $request->input('empleado_id');

        $registros = PayrollRecord::with(['employee.person'])
            ->when($empleadoId, fn ($q) => $q->where('employee_id', $empleadoId))
            ->orderBy('paid_at', 'desc')
            ->get();

        $empleados = Employee::where('is_active', true)->with('person')->get();

        $export = $request->input('export');

        if ($export === 'csv') {
            return CsvExporter::download('pagos_personal.csv', ['Empleado', 'Período', 'Horas Pagables', 'Monto Pagado', 'Fecha Pago'], $registros, fn ($r) => [
                $r->employee?->person?->full_name,
                $r->period_description,
                (float) $r->hours_payable,
                (float) $r->amount_paid,
                $r->paid_at?->format('d/m/Y'),
            ]);
        }

        if ($export === 'excel') {
            return Excel::download(new AcademyReportExport($registros, 'payroll'), 'pagos_personal.xlsx');
        }

        return view('reports.academy.payroll', compact('registros', 'empleados', 'empleadoId'));
    }
}

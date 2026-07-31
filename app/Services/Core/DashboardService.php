<?php

namespace App\Services\Core;

use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyPayment;
use App\Models\Academy\AcademyStudentAttendance;
use App\Models\Core\CashSession;
use App\Models\Core\StaffAttendance;
use App\Models\Core\Student;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreSale;
use Carbon\Carbon;

class DashboardService
{
    public static function getKpis(): array
    {
        $alumnosActivos = AcademyEnrollment::where('status', 'active')->distinct()->count('student_id');

        $asistenciasUltimoMes = AcademyStudentAttendance::where('date', '>=', Carbon::now()->subDays(30))->count();
        $alumnosTotales = Student::where('is_active', true)->count();
        $tasaAsistencia = $alumnosTotales > 0 ? round(($asistenciasUltimoMes / ($alumnosTotales * 30)) * 100, 1) : 0;

        $stockBajo = StoreProduct::where('is_active', true)
            ->where(function ($q) {
                $q->whereColumn('stock', '<=', 'min_stock')
                    ->orWhere('stock', '<=', 0);
            })
            ->count();

        $hoy = Carbon::today();
        $morosos = AcademyEnrollment::where('status', 'active')
            ->where('end_date', '<', $hoy->copy()->subDays(7))
            ->distinct()
            ->count('student_id');

        $cajasMes = CashSession::where('status', 'closed')
            ->whereMonth('closed_at', Carbon::now()->month)
            ->count();

        $ingresosAcademyMes = AcademyPayment::whereMonth('created_at', Carbon::now()->month)->sum('amount');
        $ingresosStoreMes = StoreSale::whereMonth('created_at', Carbon::now()->month)->sum('total');

        return [
            'alumnos_activos'      => $alumnosActivos,
            'tasa_asistencia'      => $tasaAsistencia,
            'stock_bajo'           => $stockBajo,
            'morosos'              => $morosos,
            'cajas_mes'            => $cajasMes,
            'ingresos_academy_mes' => round($ingresosAcademyMes, 2),
            'ingresos_store_mes'   => round($ingresosStoreMes, 2),
            'ingresos_totales_mes' => round($ingresosAcademyMes + $ingresosStoreMes, 2),
        ];
    }

    public static function getCumpleaniosProximos(): array
    {
        $hoy = Carbon::today();
        $fin = $hoy->copy()->addDays(7);

        $consulta = Student::where('is_active', true)->with('person');

        $consulta->where(function ($q) use ($hoy, $fin) {
            if ($hoy->format('m-d') <= $fin->format('m-d')) {
                $q->whereRaw("DATE_FORMAT(birth_date, '%m-%d') BETWEEN ? AND ?", [
                    $hoy->format('m-d'),
                    $fin->format('m-d'),
                ]);
            } else {
                $q->whereRaw("DATE_FORMAT(birth_date, '%m-%d') >= ?", [$hoy->format('m-d')])
                    ->orWhereRaw("DATE_FORMAT(birth_date, '%m-%d') <= ?", [$fin->format('m-d')]);
            }
        });

        return $consulta->get()
            ->map(function ($alumno) use ($hoy) {
                $edad = $alumno->person?->birth_date ? $hoy->year - $alumno->person->birth_date->year : null;

                return [
                    'student_id'  => $alumno->id,
                    'name'        => $alumno->person?->full_name,
                    'age'         => $edad,
                    'group'       => $alumno->enrollments->first()?->group?->name,
                    'tutor_phone' => $alumno->tutor_phone ?? $alumno->person?->whatsapp_phone ?? $alumno->person?->phone,
                    'whatsapp'    => $alumno->person?->whatsapp_phone ?? $alumno->tutor_phone,
                ];
            })
            ->values()
            ->toArray();
    }

    public static function getProximosAVencer(): array
    {
        $hoy = Carbon::today();
        $fin = $hoy->copy()->addDays(7);

        $enrollments = AcademyEnrollment::where('status', 'active')
            ->whereBetween('end_date', [$hoy, $fin])
            ->with(['student.person', 'plan'])
            ->get();

        return $enrollments->map(function ($inscripcion) use ($hoy) {
            $diasRestantes = $hoy->diffInDays($inscripcion->end_date);

            return [
                'student_id'     => $inscripcion->student_id,
                'name'           => $inscripcion->student?->person?->full_name,
                'days_remaining' => $diasRestantes,
                'amount'         => $inscripcion->plan?->price,
                'whatsapp'       => $inscripcion->student?->person?->whatsapp_phone ?? $inscripcion->student?->tutor_phone,
            ];
        })->toArray();
    }

    public static function getPersonalDentro(): array
    {
        $asistencias = StaffAttendance::where('status', 'inside')
            ->whereDate('date', Carbon::today())
            ->with('employee.person', 'employee.role')
            ->get();

        return $asistencias->map(function ($att) {
            return [
                'employee_id' => $att->employee_id,
                'name'        => $att->employee?->person?->full_name,
                'entry_time'  => $att->entry_time,
                'role'        => $att->employee?->role?->name ?? 'Personal',
            ];
        })->toArray();
    }

    public static function getDiscrepanciasPendientes()
    {
        return CashSession::where('status', 'closed')
            ->where('discrepancy_pending_review', true)
            ->with('operator.person')
            ->orderBy('closed_at', 'desc')
            ->get();
    }

    public static function getCierresForzados()
    {
        return CashSession::where('status', 'closed')
            ->whereNotNull('force_closed_by')
            ->with(['operator.person', 'forceClosedBy.person'])
            ->orderBy('closed_at', 'desc')
            ->get();
    }
}

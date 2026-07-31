<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StorePayrollRequest;
use App\Models\Core\Employee;
use App\Models\Core\PayrollRecord;
use App\Models\Core\StaffAttendance;
use App\Models\Core\TeacherSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $empleadoId = $request->input('empleado_id');

        $registros = PayrollRecord::with(['employee.person', 'employee.role'])
            ->when($empleadoId, fn ($q) => $q->where('employee_id', $empleadoId))
            ->orderBy('paid_at', 'desc')
            ->paginate(20);

        $empleados = Employee::where('is_active', true)
            ->where('salary_type', '!=', 'none')
            ->with('person')
            ->get();

        return view('core.payroll.index', compact('registros', 'empleados', 'empleadoId'));
    }

    public function create(Request $request)
    {
        $empleadoId = $request->input('empleado_id');
        $empleado = null;
        $horasRegistradas = 0;
        $horasEsperadas = 0;
        $suggestedAmount = null;
        $periodoDescripcion = '';
        $periodoInicio = null;
        $periodoFin = null;

        $empleados = Employee::where('is_active', true)
            ->where('salary_type', '!=', 'none')
            ->with('person')
            ->get();

        if ($empleadoId) {
            $empleado = Employee::with('person', 'role')->findOrFail($empleadoId);

            $periodoInicio = Carbon::now()->startOfMonth();
            $periodoFin = Carbon::now()->endOfMonth();
            $periodoDescripcion = 'Mes de ' . $periodoInicio->format('F Y');

            $horasRegistradas = StaffAttendance::where('employee_id', $empleado->id)
                ->where('status', 'completed')
                ->whereBetween('date', [$periodoInicio, $periodoFin])
                ->sum('payable_hours');

            $horasEsperadas = $this->calcularHorasEsperadas($empleado, $periodoInicio, $periodoFin);

            $suggestedAmount = $this->calcularMontoSugerido($empleado, $horasRegistradas, $periodoInicio, $periodoFin);
        }

        return view('core.payroll.create', compact(
            'empleado',
            'empleadoId',
            'empleados',
            'horasRegistradas',
            'horasEsperadas',
            'suggestedAmount',
            'periodoDescripcion',
            'periodoInicio',
            'periodoFin'
        ));
    }

    public function store(StorePayrollRequest $request)
    {
        $empleado = Employee::findOrFail($request->employee_id);

        $periodoInicio = $request->period_start ? Carbon::parse($request->period_start) : null;
        $periodoFin = $request->period_end ? Carbon::parse($request->period_end) : null;

        $horasRegistradas = 0;
        $horasEsperadas = 0;
        $suggestedAmount = null;

        if ($periodoInicio && $periodoFin) {
            $horasRegistradas = StaffAttendance::where('employee_id', $empleado->id)
                ->where('status', 'completed')
                ->whereBetween('date', [$periodoInicio, $periodoFin])
                ->sum('payable_hours');

            $horasEsperadas = $this->calcularHorasEsperadas($empleado, $periodoInicio, $periodoFin);

            $suggestedAmount = $this->calcularMontoSugerido($empleado, $horasRegistradas, $periodoInicio, $periodoFin);
        }

        $registro = PayrollRecord::create([
            'employee_id'            => $empleado->id,
            'period_description'     => $request->period_description,
            'period_start'           => $periodoInicio,
            'period_end'             => $periodoFin,
            'hours_registered'       => $horasRegistradas,
            'hours_expected'         => $horasEsperadas,
            'hours_payable'          => $horasRegistradas,
            'suggested_amount'       => $suggestedAmount,
            'amount_paid'            => $request->amount_paid,
            'salary_type_snapshot'   => $empleado->salary_type,
            'payment_basis_snapshot' => $empleado->payment_basis,
            'hourly_rate_snapshot'   => $empleado->hourly_rate,
            'fixed_salary_snapshot'  => $empleado->fixed_salary_amount,
            'notes'                  => $request->notes,
            'registered_by'          => auth()->id(),
            'paid_at'                => now(),
        ]);

        return redirect()->route('payroll.show', $registro)->with('exito', 'Pago registrado correctamente.');
    }

    public function show(PayrollRecord $registro)
    {
        $registro->load('employee.person', 'employee.role');

        return view('core.payroll.show', compact('registro'));
    }

    private function calcularHorasEsperadas(Employee $empleado, Carbon $inicio, Carbon $fin): float
    {
        $bloques = TeacherSchedule::where('employee_id', $empleado->id)
            ->where('is_active', true)
            ->get()
            ->groupBy('day_of_week');

        $horas = 0;
        $fecha = $inicio->copy();

        while ($fecha <= $fin) {
            foreach ($bloques->get($fecha->dayOfWeekIso, collect()) as $bloque) {
                $horaInicio = Carbon::parse($bloque->start_time);
                $horaFin = Carbon::parse($bloque->end_time);
                $horas += $horaInicio->diffInHours($horaFin);
            }

            $fecha->addDay();
        }

        return round($horas, 2);
    }

    private function calcularMontoSugerido(Employee $empleado, float $horasRegistradas, Carbon $inicio, Carbon $fin): ?float
    {
        if ($empleado->salary_type === 'hourly' && $empleado->hourly_rate) {
            return round($horasRegistradas * $empleado->hourly_rate, 2);
        }

        if ($empleado->salary_type === 'daily' && $empleado->daily_rate) {
            $diasLaborables = 0;
            $fecha = $inicio->copy();

            while ($fecha <= $fin) {
                if ($fecha->isWeekday()) {
                    $diasLaborables++;
                }
                $fecha->addDay();
            }

            return round($diasLaborables * $empleado->daily_rate, 2);
        }

        $diasTotales = $inicio->diffInDays($fin) + 1;

        if ($empleado->salary_type === 'monthly' && $empleado->fixed_salary_amount) {
            $diasMes = $inicio->copy()->endOfMonth()->day;

            return round(($empleado->fixed_salary_amount / $diasMes) * $diasTotales, 2);
        }

        if ($empleado->salary_type === 'biweekly' && $empleado->fixed_salary_amount) {
            return round(($empleado->fixed_salary_amount / 15) * $diasTotales, 2);
        }

        if ($empleado->salary_type === 'weekly' && $empleado->fixed_salary_amount) {
            return round(($empleado->fixed_salary_amount / 7) * $diasTotales, 2);
        }

        return null;
    }
}

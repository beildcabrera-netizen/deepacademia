<?php

namespace App\Services\Core;

use App\Models\Core\Employee;
use App\Models\Core\Setting;
use App\Models\Core\StaffAttendance;
use App\Models\Core\TeacherSchedule;
use Carbon\Carbon;

class StaffAttendanceService
{
    public static function getDuracionClase(): int
    {
        return (int) Setting::obtener('duracion_clase_minutos', 60);
    }

    public static function getUmbralHueco(): int
    {
        return (int) Setting::obtener('hueco_jornada_minutos', 30);
    }

    public static function procesarEscaneoEmpleado(Employee $empleado, string $metodo = 'barcode', ?Carbon $momento = null): array
    {
        $ahora = $momento ?? Carbon::now();
        $hoy = $ahora->copy()->startOfDay();

        $asistencia = StaffAttendance::where('employee_id', $empleado->id)
            ->where('date', $hoy->toDateString())
            ->whereIn('status', ['inside', 'paused'])
            ->first();

        if (!$asistencia) {
            return self::registrarEntrada($empleado, $ahora, $metodo);
        }

        if ($asistencia->status === 'paused') {
            return self::reanudarJornada($asistencia, $ahora);
        }

        return self::procesarSalidaOPausa($asistencia, $empleado, $ahora);
    }

    private static function registrarEntrada(Employee $empleado, Carbon $ahora, string $metodo): array
    {
        self::cerrarJornadasPendientes($empleado);

        $asistencia = StaffAttendance::create([
            'employee_id'      => $empleado->id,
            'date'             => $ahora->toDateString(),
            'entry_time'       => $ahora->format('H:i:s'),
            'entry_method'     => $metodo,
            'exit_time'        => null,
            'exit_method'      => null,
            'entry_verified_by' => auth()->id(),
            'exit_verified_by'  => null,
            'status'           => 'inside',
            'raw_hours'        => null,
            'payable_hours'    => null,
            'paused_at'        => null,
            'resumed_at'       => null,
            'total_pause_minutes' => 0,
            'auto_closed_at'   => null,
        ]);

        return [
            'success' => true,
            'type' => 'employee',
            'name' => $empleado->person?->full_name ?? 'Empleado',
            'role' => $empleado->role?->name ?? 'Personal',
            'message' => 'Entrada registrada correctamente',
            'sound' => 'success.wav',
            'additional_info' => [
                'employee_id' => $empleado->id,
                'status' => 'inside',
                'entry_time' => $ahora->format('H:i:s'),
            ],
        ];
    }

    public static function reanudarJornada(StaffAttendance $asistencia, Carbon $ahora): array
    {
        $asistencia->update([
            'status' => 'inside',
            'resumed_at' => $ahora->format('H:i:s'),
        ]);

        $pausaInicio = Carbon::parse($asistencia->paused_at);
        $minutosPausa = max(0, $pausaInicio->diffInMinutes($ahora));
        $asistencia->increment('total_pause_minutes', $minutosPausa);

        return [
            'success' => true,
            'type' => 'employee',
            'name' => $asistencia->employee?->person?->full_name ?? 'Empleado',
            'role' => $asistencia->employee?->role?->name ?? 'Personal',
            'message' => 'Jornada reanudada',
            'sound' => 'success.wav',
            'additional_info' => [
                'status' => 'inside',
                'pause_minutes' => $minutosPausa,
            ],
        ];
    }

    private static function procesarSalidaOPausa(StaffAttendance $asistencia, Employee $empleado, Carbon $ahora): array
    {
        $diaSemana = $ahora->dayOfWeekIso;

        $bloques = TeacherSchedule::where('employee_id', $empleado->id)
            ->where('day_of_week', $diaSemana)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        if ($bloques->isEmpty()) {
            return self::cerrarJornada($asistencia, $ahora);
        }

        $bloqueActual = null;
        $indiceActual = null;
        foreach ($bloques as $i => $bloque) {
            $inicio = Carbon::parse($bloque->start_time);
            $fin = Carbon::parse($bloque->end_time);
            if ($ahora->between($inicio, $fin)) {
                $bloqueActual = $bloque;
                $indiceActual = $i;
                break;
            }
        }

        if (!$bloqueActual) {
            $siguiente = null;
            foreach ($bloques as $bloque) {
                $inicio = Carbon::parse($bloque->start_time);
                if ($inicio->gt($ahora)) {
                    $siguiente = $bloque;
                    break;
                }
            }

            if ($siguiente) {
                $inicioSiguiente = Carbon::parse($siguiente->start_time);
                $diferencia = $ahora->diffInMinutes($inicioSiguiente);

                if ($diferencia <= self::getUmbralHueco()) {
                    return self::pausarJornada($asistencia, $ahora, $siguiente);
                }
            }

            return self::cerrarJornada($asistencia, $ahora);
        }

        $siguiente = $bloques->get($indiceActual + 1);
        if ($siguiente) {
            $finActual = Carbon::parse($bloqueActual->end_time);
            $inicioSiguiente = Carbon::parse($siguiente->start_time);
            $diferencia = $finActual->diffInMinutes($inicioSiguiente);

            if ($diferencia <= self::getUmbralHueco()) {
                return self::pausarJornada($asistencia, $ahora, $siguiente);
            }
        }

        return self::cerrarJornada($asistencia, $ahora);
    }

    private static function pausarJornada(StaffAttendance $asistencia, Carbon $ahora, ?TeacherSchedule $siguienteBloque = null): array
    {
        $asistencia->update([
            'status' => 'paused',
            'paused_at' => $ahora->format('H:i:s'),
        ]);

        $mensaje = 'Jornada en pausa';
        if ($siguienteBloque) {
            $mensaje .= ' - Próximo bloque a las ' . Carbon::parse($siguienteBloque->start_time)->format('H:i');
        }

        return [
            'success' => true,
            'type' => 'employee',
            'name' => $asistencia->employee?->person?->full_name ?? 'Empleado',
            'role' => $asistencia->employee?->role?->name ?? 'Personal',
            'message' => $mensaje,
            'sound' => 'warning.wav',
            'additional_info' => [
                'status' => 'paused',
                'paused_at' => $ahora->format('H:i:s'),
            ],
        ];
    }

    private static function cerrarJornada(StaffAttendance $asistencia, Carbon $ahora): array
    {
        $entrada = Carbon::parse($asistencia->entry_time);
        $minutosBrutos = $entrada->diffInMinutes($ahora);
        $minutosPausa = $asistencia->total_pause_minutes ?? 0;
        $minutosReales = max(0, $minutosBrutos - $minutosPausa);

        $rawHours = round($minutosReales / 60, 2);

        $politica = $asistencia->employee?->salary_type === 'hourly' ? 'profesor_hora' : 'personal_fijo';
        $payableHours = self::calcularHorasPagar($asistencia, $rawHours, $politica);

        $asistencia->update([
            'exit_time' => $ahora->format('H:i:s'),
            'exit_method' => 'barcode',
            'exit_verified_by' => auth()->id(),
            'status' => 'completed',
            'raw_hours' => $rawHours,
            'payable_hours' => $payableHours,
            'auto_closed_at' => null,
        ]);

        return [
            'success' => true,
            'type' => 'employee',
            'name' => $asistencia->employee?->person?->full_name ?? 'Empleado',
            'role' => $asistencia->employee?->role?->name ?? 'Personal',
            'message' => 'Jornada cerrada - Horas: ' . number_format($payableHours, 2),
            'sound' => 'success.wav',
            'additional_info' => [
                'status' => 'completed',
                'raw_hours' => $rawHours,
                'payable_hours' => $payableHours,
            ],
        ];
    }

    private static function cerrarJornadasPendientes(Employee $empleado): void
    {
        $pendientes = StaffAttendance::where('employee_id', $empleado->id)
            ->whereIn('status', ['inside', 'paused'])
            ->where('date', '<', Carbon::today())
            ->get();

        foreach ($pendientes as $asistencia) {
            $cierre = Carbon::parse($asistencia->date->format('Y-m-d') . ' 22:00:00');
            $asistencia->update([
                'exit_time' => $cierre->format('H:i:s'),
                'status' => 'auto_closed',
                'auto_closed_at' => $cierre->format('H:i:s'),
                'raw_hours' => 0,
                'payable_hours' => 0,
            ]);
        }
    }

    public static function calcularHorasPagar(StaffAttendance $asistencia, float $rawHours, string $policyType): float
    {
        $entrada = Carbon::parse($asistencia->entry_time);
        $salida = Carbon::parse($asistencia->exit_time ?? now());

        $diaSemana = $asistencia->date->dayOfWeekIso;
        $bloques = TeacherSchedule::where('employee_id', $asistencia->employee_id)
            ->where('day_of_week', $diaSemana)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $bloque = null;
        foreach ($bloques as $b) {
            $inicio = Carbon::parse($b->start_time);
            $fin = Carbon::parse($b->end_time);
            if ($entrada->between($inicio, $fin)) {
                $bloque = $b;
                break;
            }
        }

        if (!$bloque) {
            return round($rawHours, 2);
        }

        $bloqueStart = Carbon::parse($bloque->start_time);
        $bloqueEnd = Carbon::parse($bloque->end_time);
        $horasBloque = $bloqueEnd->diffInMinutes($bloqueStart) / 60;

        if ($policyType === 'profesor_hora') {
            $limiteTarde = $bloqueStart->copy()->addMinutes(5);
            $minutosTarde = max(0, $entrada->diffInMinutes($limiteTarde));
            $rawHours -= $minutosTarde / 60;

            $minutosAntes = max(0, $bloqueEnd->diffInMinutes($salida));
            $rawHours -= $minutosAntes / 60;

            $maxHoras = $horasBloque + (15 / 60);
            $payable = min($rawHours, $maxHoras);

            if ($payable < 1) {
                return 0;
            }

            return round(max(0, $payable), 2);
        }

        return round($rawHours, 2);
    }
}

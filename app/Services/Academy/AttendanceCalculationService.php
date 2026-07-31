<?php

namespace App\Services\Academy;

use App\Models\Academy\AcademyGroup;
use Carbon\Carbon;

class AttendanceCalculationService
{
    /**
     * Verifica si un alumno puede entrar según su horario asignado
     */
    public static function validarVentanaAcceso(AcademyGroup $grupo, Carbon $horaActual): array
    {
        $tolerancia = $grupo->tolerance_minutes;
        $inicioPermitido = Carbon::parse($grupo->schedule_start)->subMinutes($tolerancia);
        $finPermitido = Carbon::parse($grupo->schedule_end)->addMinutes($tolerancia);
        $horaSolo = Carbon::parse($horaActual->format('H:i:s'));

        $puedeEntrar = $horaSolo->between($inicioPermitido, $finPermitido);
        $minutosTarde = 0;

        if ($puedeEntrar) {
            $inicioClase = Carbon::parse($grupo->schedule_start);
            if ($horaSolo->gt($inicioClase)) {
                $minutosTarde = $inicioClase->diffInMinutes($horaSolo);
            }
        }

        return [
            'puede_entrar' => $puedeEntrar,
            'minutos_tarde' => $minutosTarde,
            'inicio_permitido' => $inicioPermitido->format('H:i'),
            'fin_permitido' => $finPermitido->format('H:i'),
        ];
    }

    /**
     * Verifica si hoy es día de clase para el grupo
     */
    public static function esDiaDeClase(AcademyGroup $grupo, Carbon $fecha = null): bool
    {
        $fecha = $fecha ?? Carbon::today();
        $diaSemana = $fecha->dayOfWeekIso; // 1=Lunes, 7=Domingo
        $diasMap = ['Lun' => 1, 'Mar' => 2, 'Mie' => 3, 'Jue' => 4, 'Vie' => 5, 'Sab' => 6, 'Dom' => 7];
        $diasGrupo = array_map('trim', explode(',', $grupo->days_of_week));

        foreach ($diasGrupo as $dia) {
            if (isset($diasMap[$dia]) && $diasMap[$dia] == $diaSemana) {
                return true;
            }
        }

        return false;
    }

    /**
     * Calcula la fecha de vencimiento según el plan
     */
    public static function calcularFechaVencimiento(Carbon $fechaInicio, int $duracionDias): Carbon
    {
        return $fechaInicio->copy()->addDays($duracionDias);
    }
}

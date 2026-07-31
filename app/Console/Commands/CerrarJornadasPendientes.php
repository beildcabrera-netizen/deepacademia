<?php

namespace App\Console\Commands;

use App\Models\Core\StaffAttendance;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CerrarJornadasPendientes extends Command
{
    protected $signature = 'asistencias:cerrar-pendientes';

    protected $description = 'Cierra automáticamente jornadas de días anteriores que quedaron abiertas';

    public function handle(): int
    {
        $pendientes = StaffAttendance::whereIn('status', ['inside', 'paused'])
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
            $this->info("Jornada cerrada automáticamente para empleado ID {$asistencia->employee_id} del {$asistencia->date->format('d/m/Y')}");
        }

        $this->info('Proceso completado: ' . $pendientes->count() . ' jornadas cerradas.');

        return self::SUCCESS;
    }
}

<?php

use App\Models\Core\Employee;
use App\Models\Core\StaffAttendance;
use App\Models\Core\TeacherSchedule;
use App\Services\Core\StaffAttendanceService;

it('calcula horas con política de profesor por hora', function () {
    $empleado = Employee::factory()->create(['salary_type' => 'hourly', 'hourly_rate' => 50]);

    $asistencia = StaffAttendance::factory()->create([
        'employee_id' => $empleado->id,
        'entry_time' => '09:00:00',
        'exit_time' => '10:30:00',
        'total_pause_minutes' => 0,
        'status' => 'completed',
    ]);

    $payable = StaffAttendanceService::calcularHorasPagar($asistencia, 1.5, 'profesor_hora');

    expect($payable)->toBe(1.5);
});

it('aplica descuento por tardanza en política de profesor por hora', function () {
    $empleado = Employee::factory()->create(['salary_type' => 'hourly']);

    $asistencia = StaffAttendance::factory()->create([
        'employee_id' => $empleado->id,
        'entry_time' => '09:10:00',
        'exit_time' => '10:10:00',
        'total_pause_minutes' => 0,
        'status' => 'completed',
    ]);

    TeacherSchedule::factory()->create([
        'employee_id' => $empleado->id,
        'day_of_week' => $asistencia->date->dayOfWeekIso,
        'start_time' => '09:00:00',
        'end_time' => '10:00:00',
        'is_active' => true,
    ]);

    $payable = StaffAttendanceService::calcularHorasPagar($asistencia, 1.0, 'profesor_hora');

    expect($payable)->toBe(0.0);
});

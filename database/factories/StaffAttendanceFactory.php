<?php

namespace Database\Factories;

use App\Models\Core\StaffAttendance;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffAttendanceFactory extends Factory
{
    protected $model = StaffAttendance::class;

    public function definition(): array
    {
        return [
            'employee_id' => EmployeeFactory::new(),
            'date' => fake()->date(),
            'entry_time' => '09:00:00',
            'entry_method' => 'barcode',
            'status' => 'inside',
            'total_pause_minutes' => 0,
        ];
    }
}

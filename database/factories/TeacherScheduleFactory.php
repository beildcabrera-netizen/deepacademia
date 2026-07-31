<?php

namespace Database\Factories;

use App\Models\Core\TeacherSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherScheduleFactory extends Factory
{
    protected $model = TeacherSchedule::class;

    public function definition(): array
    {
        return [
            'employee_id' => EmployeeFactory::new(),
            'day_of_week' => fake()->numberBetween(1, 7),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'is_active' => true,
        ];
    }
}

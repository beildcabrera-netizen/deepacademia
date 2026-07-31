<?php

namespace Database\Factories;

use App\Models\Academy\AcademyGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademyGroupFactory extends Factory
{
    protected $model = AcademyGroup::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'schedule_start' => '09:00:00',
            'schedule_end' => '10:00:00',
            'days_of_week' => '1,2,3,4,5',
            'max_capacity' => fake()->numberBetween(10, 30),
            'tolerance_minutes' => 5,
            'is_active' => true,
        ];
    }
}

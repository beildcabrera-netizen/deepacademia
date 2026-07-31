<?php

namespace Database\Factories;

use App\Models\Academy\AcademyPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademyPlanFactory extends Factory
{
    protected $model = AcademyPlan::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'type' => 'regular',
            'subtype' => 'monthly',
            'price' => fake()->randomFloat(2, 100, 300),
            'duration_days' => 30,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}

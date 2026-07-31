<?php

namespace Database\Factories;

use App\Models\Academy\AcademyEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademyEnrollmentFactory extends Factory
{
    protected $model = AcademyEnrollment::class;

    public function definition(): array
    {
        $start = fake()->date();

        return [
            'student_id' => StudentFactory::new(),
            'group_id' => AcademyGroupFactory::new(),
            'plan_id' => AcademyPlanFactory::new(),
            'start_date' => $start,
            'end_date' => \Illuminate\Support\Carbon::parse($start)->addDays(30)->toDateString(),
            'original_end_date' => \Illuminate\Support\Carbon::parse($start)->addDays(30)->toDateString(),
            'price_paid' => fake()->randomFloat(2, 100, 300),
            'status' => 'active',
        ];
    }
}

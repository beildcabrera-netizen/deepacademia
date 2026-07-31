<?php

namespace Database\Factories;

use App\Models\Core\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'person_id' => PersonFactory::new(),
            'enrollment_date' => fake()->date(),
            'tutor_name' => fake()->optional()->name(),
            'tutor_phone' => fake()->optional()->numerify('6#######'),
            'tutor_relationship' => fake()->optional()->randomElement(['Padre', 'Madre', 'Tutor', 'Abuelo']),
            'is_active' => true,
        ];
    }
}

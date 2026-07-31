<?php

namespace Database\Factories;

use App\Models\Core\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonFactory extends Factory
{
    protected $model = Person::class;

    public function definition(): array
    {
        return [
            'ci_number' => fake()->unique()->numerify('########'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'phone' => fake()->optional()->numerify('6#######'),
            'whatsapp_phone' => fake()->optional()->numerify('6#######'),
            'address' => fake()->optional()->address(),
            'birth_date' => fake()->optional()->date('Y-m-d', '-5 years'),
            'emergency_contact_name' => fake()->optional()->name(),
            'emergency_contact_phone' => fake()->optional()->numerify('6#######'),
        ];
    }
}

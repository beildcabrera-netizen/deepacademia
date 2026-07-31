<?php

namespace Database\Factories;

use App\Models\Core\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'person_id' => PersonFactory::new(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'can_login' => true,
            'is_active' => true,
            'can_force_close_cash' => false,
            'can_approve_discounts' => false,
        ];
    }
}

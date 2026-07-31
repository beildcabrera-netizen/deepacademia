<?php

namespace Database\Factories;

use App\Models\Core\CashSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashSessionFactory extends Factory
{
    protected $model = CashSession::class;

    public function definition(): array
    {
        return [
            'operator_id' => UserFactory::new(),
            'shift' => 'morning',
            'opening_amount' => fake()->randomFloat(2, 50, 500),
            'status' => 'open',
            'opened_at' => now(),
        ];
    }
}

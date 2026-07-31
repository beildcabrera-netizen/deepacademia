<?php

namespace Database\Factories;

use App\Models\Academy\AcademyPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademyPaymentFactory extends Factory
{
    protected $model = AcademyPayment::class;

    public function definition(): array
    {
        return [
            'cash_session_id' => CashSessionFactory::new(),
            'enrollment_id' => AcademyEnrollmentFactory::new(),
            'student_id' => StudentFactory::new(),
            'amount' => fake()->randomFloat(2, 20, 200),
            'payment_method' => fake()->randomElement(['cash', 'transfer', 'card']),
            'registered_by' => UserFactory::new(),
            'receipt_number' => fake()->unique()->numerify('RCPT-########'),
        ];
    }
}

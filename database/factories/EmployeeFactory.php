<?php

namespace Database\Factories;

use App\Models\Core\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'person_id' => PersonFactory::new(),
            'role_id' => RoleFactory::new(),
            'hire_date' => fake()->date(),
            'salary_type' => 'none',
            'payment_basis' => 'none',
            'hourly_rate' => null,
            'daily_rate' => null,
            'fixed_salary_amount' => null,
            'attendance_required' => false,
            'is_active' => true,
        ];
    }
}

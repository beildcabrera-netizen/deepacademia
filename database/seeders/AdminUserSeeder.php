<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Core\Person;
use App\Models\Core\User;
use App\Models\Core\Employee;
use App\Models\Core\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Role::where('name', 'Admin')->firstOrFail();

        $persona = Person::create([
            'ci_number' => 'ADMIN001',
            'first_name' => 'Administrador',
            'last_name' => 'Sistema',
            'phone' => '00000000',
            'whatsapp_phone' => '00000000',
            'address' => 'Oficina Central',
            'birth_date' => '1990-01-01',
            'emergency_contact_name' => 'Soporte',
            'emergency_contact_phone' => '00000000',
        ]);

        $usuario = User::create([
            'person_id' => $persona->id,
            'email' => 'admin@sistema.local',
            'password' => Hash::make('admin123'),
            'can_login' => true,
            'is_active' => true,
            'can_force_close_cash' => true,
            'can_approve_discounts' => true,
        ]);

        Employee::create([
            'person_id' => $persona->id,
            'role_id' => $rolAdmin->id,
            'hire_date' => now(),
            'salary_type' => 'monthly',
            'payment_basis' => 'fixed_amount',
            'fixed_salary_amount' => 0,
            'attendance_required' => false,
            'is_active' => true,
            'created_by' => $usuario->id,
        ]);
    }
}

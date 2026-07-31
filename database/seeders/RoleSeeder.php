<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Core\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'guard_name' => 'web'],
            ['name' => 'Recepcionista/Cajero', 'guard_name' => 'web'],
            ['name' => 'Profesor con Acceso', 'guard_name' => 'web'],
            ['name' => 'Solo Asistencia', 'guard_name' => 'web'],
        ];

        foreach ($roles as $rol) {
            Role::firstOrCreate(['name' => $rol['name']], $rol);
        }
    }
}

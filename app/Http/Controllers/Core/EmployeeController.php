<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\StoreEmployeeRequest;
use App\Http\Requests\Core\UpdateEmployeeRequest;
use App\Models\Core\Employee;
use App\Models\Core\Person;
use App\Models\Core\Role;
use App\Models\Core\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $empleados = Employee::with(['person', 'role'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('core.empleados.index', compact('empleados'));
    }

    public function create()
    {
        $this->authorize('create', Employee::class);

        $personasSinEmpleado = Person::whereDoesntHave('employee')
            ->orderBy('last_name')
            ->get();

        $roles = auth()->user()?->esAdmin()
            ? Role::all()
            : Role::where('name', '!=', 'Admin')->get();

        return view('core.empleados.create', compact('personasSinEmpleado', 'roles'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $this->authorize('create', Employee::class);

        $datos = $request->validated();

        $empleado = Employee::create([
            'person_id' => $datos['person_id'],
            'role_id' => $datos['role_id'],
            'hire_date' => $datos['hire_date'] ?? now(),
            'salary_type' => $datos['salary_type'],
            'payment_basis' => $datos['payment_basis'],
            'hourly_rate' => $datos['hourly_rate'] ?? null,
            'daily_rate' => $datos['daily_rate'] ?? null,
            'fixed_salary_amount' => $datos['fixed_salary_amount'] ?? null,
            'attendance_required' => $datos['attendance_required'] ?? false,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        if (!empty($datos['can_login']) && !empty($datos['email']) && !$empleado->person?->user) {
            User::create([
                'person_id' => $datos['person_id'],
                'email' => $datos['email'],
                'password' => $datos['password'] ?? 'password123',
                'can_login' => true,
                'is_active' => true,
            ]);
        }

        return redirect()->route('empleados.show', $empleado)
            ->with('exito', 'Empleado registrado correctamente.');
    }

    public function show(Employee $empleado)
    {
        $empleado->load(['person', 'role', 'schedules.group', 'attendances']);

        return view('core.empleados.show', compact('empleado'));
    }

    public function edit(Employee $empleado)
    {
        $this->authorize('update', $empleado);

        $roles = auth()->user()?->esAdmin()
            ? Role::all()
            : Role::where('name', '!=', 'Admin')->get();

        return view('core.empleados.edit', compact('empleado', 'roles'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $empleado)
    {
        $datos = $request->validated();

        $empleado->update(Arr::only($datos, $empleado->getFillable()));

        if ($empleado->person?->user) {
            $empleado->person->user->update([
                'can_force_close_cash' => $datos['can_force_close_cash'] ?? false,
                'can_approve_discounts' => $datos['can_approve_discounts'] ?? false,
            ]);
        }

        return redirect()->route('empleados.show', $empleado)
            ->with('exito', 'Empleado actualizado correctamente.');
    }

    public function destroy(Employee $empleado)
    {
        $this->authorize('delete', $empleado);

        $empleado->update(['is_active' => false]);

        if ($empleado->person?->user) {
            $empleado->person->user->update(['is_active' => false]);
        }

        return redirect()->route('empleados.index')
            ->with('exito', 'Empleado desactivado correctamente.');
    }
}

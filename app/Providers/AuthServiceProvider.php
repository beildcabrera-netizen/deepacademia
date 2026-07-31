<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Core\Employee;
use App\Models\Core\CashSession;
use App\Models\Core\Student;
use App\Policies\EmployeePolicy;
use App\Policies\CashSessionPolicy;
use App\Policies\StudentPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Employee::class => EmployeePolicy::class,
        CashSession::class => CashSessionPolicy::class,
        Student::class => StudentPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}

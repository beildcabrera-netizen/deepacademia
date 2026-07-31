<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'role_id',
        'hire_date',
        'salary_type',
        'payment_basis',
        'hourly_rate',
        'daily_rate',
        'fixed_salary_amount',
        'attendance_required',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'hourly_rate' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'fixed_salary_amount' => 'decimal:2',
        'attendance_required' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TeacherSchedule::class, 'employee_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StaffAttendance::class, 'employee_id');
    }
}

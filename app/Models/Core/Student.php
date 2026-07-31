<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'enrollment_date',
        'tutor_name',
        'tutor_phone',
        'tutor_relationship',
        'is_active',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(\App\Models\Academy\AcademyEnrollment::class, 'student_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(\App\Models\Academy\AcademyStudentAttendance::class, 'student_id');
    }
}

<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyEnrollment extends Model
{
    use HasFactory;

    protected $table = 'academy_enrollments';

    protected $fillable = [
        'student_id',
        'group_id',
        'plan_id',
        'start_date',
        'end_date',
        'original_end_date',
        'price_paid',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'original_end_date' => 'date',
        'price_paid' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\Student::class, 'student_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(AcademyGroup::class, 'group_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(AcademyPlan::class, 'plan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(AcademyPayment::class, 'enrollment_id');
    }

    public function freezes(): HasMany
    {
        return $this->hasMany(AcademyFreeze::class, 'enrollment_id');
    }
}

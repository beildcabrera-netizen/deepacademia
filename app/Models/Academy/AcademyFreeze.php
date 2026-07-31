<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyFreeze extends Model
{
    use HasFactory;

    protected $table = 'academy_freezes';

    protected $fillable = [
        'enrollment_id',
        'start_date',
        'end_date',
        'days_requested',
        'days_approved',
        'approved_by',
        'approved_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(AcademyEnrollment::class, 'enrollment_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\Employee::class, 'approved_by');
    }
}

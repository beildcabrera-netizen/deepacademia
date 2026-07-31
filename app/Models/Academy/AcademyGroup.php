<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyGroup extends Model
{
    use HasFactory;

    protected $table = 'academy_groups';

    protected $fillable = [
        'name',
        'schedule_start',
        'schedule_end',
        'days_of_week',
        'max_capacity',
        'professor_id',
        'tolerance_minutes',
        'is_active',
    ];

    protected $casts = [
        'schedule_start' => 'datetime:H:i',
        'schedule_end' => 'datetime:H:i',
        'tolerance_minutes' => 'integer',
        'is_active' => 'boolean',
    ];

    public function professor(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\Employee::class, 'professor_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(AcademyEnrollment::class, 'group_id');
    }
}

<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyStudentAttendance extends Model
{
    use HasFactory;

    protected $table = 'academy_student_attendances';

    protected $fillable = [
        'student_id',
        'enrollment_id',
        'group_id',
        'date',
        'entry_time',
        'entry_method',
        'verified_by',
        'is_within_window',
        'minutes_late',
    ];

    protected $casts = [
        'date' => 'date',
        'is_within_window' => 'boolean',
        'minutes_late' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\Student::class, 'student_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(AcademyGroup::class, 'group_id');
    }
}

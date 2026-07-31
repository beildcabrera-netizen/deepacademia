<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademyGroupChange extends Model
{
    use HasFactory;

    protected $table = 'academy_group_changes';

    protected $fillable = [
        'enrollment_id',
        'from_group_id',
        'to_group_id',
        'changed_at',
        'reason',
        'changed_by',
    ];

    protected $casts = [
        'changed_at' => 'date',
    ];
}

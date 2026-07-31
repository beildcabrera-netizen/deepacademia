<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyPlan extends Model
{
    use HasFactory;

    protected $table = 'academy_plans';

    protected $fillable = [
        'name',
        'type',
        'subtype',
        'price',
        'duration_days',
        'description',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(AcademyEnrollment::class, 'plan_id');
    }
}

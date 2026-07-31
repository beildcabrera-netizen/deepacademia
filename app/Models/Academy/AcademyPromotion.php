<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyPromotion extends Model
{
    use HasFactory;

    protected $table = 'academy_promotions';

    protected $fillable = [
        'name',
        'code',
        'type',
        'value',
        'applies_to',
        'plan_id',
        'start_date',
        'end_date',
        'max_uses',
        'uses_count',
        'requires_condition',
        'condition_value',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(AcademyPlan::class, 'plan_id');
    }
}

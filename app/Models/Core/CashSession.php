<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'operator_id',
        'shift',
        'opening_amount',
        'closing_amount',
        'status',
        'opened_at',
        'closed_at',
        'discrepancy',
        'discrepancy_reviewed',
        'reviewed_by',
        'discrepancy_notes',
        'discrepancy_pending_review',
        'force_closed_by',
        'force_close_notes',
        'notes',
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'discrepancy' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'discrepancy_reviewed' => 'boolean',
        'discrepancy_pending_review' => 'boolean',
    ];

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'cash_session_id');
    }

    public function forceClosedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'force_closed_by');
    }

    public function academyPayments(): HasMany
    {
        return $this->hasMany(\App\Models\Academy\AcademyPayment::class, 'cash_session_id');
    }

    public function storeSales(): HasMany
    {
        return $this->hasMany(\App\Models\Store\StoreSale::class, 'cash_session_id');
    }
}

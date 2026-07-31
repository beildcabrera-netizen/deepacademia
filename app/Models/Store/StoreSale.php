<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreSale extends Model
{
    use HasFactory;

    protected $table = 'store_sales';

    protected $fillable = [
        'cash_session_id',
        'total',
        'payment_method',
        'discount_amount',
        'registered_by',
        'ticket_number',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(StoreSaleItem::class, 'sale_id');
    }

    public function cashSession(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\CashSession::class, 'cash_session_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\User::class, 'registered_by');
    }
}

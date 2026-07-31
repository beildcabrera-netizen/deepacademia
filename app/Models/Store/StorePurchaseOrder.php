<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorePurchaseOrder extends Model
{
    use HasFactory;

    protected $table = 'store_purchase_orders';

    protected $fillable = [
        'supplier_id',
        'status',
        'total',
        'order_date',
        'received_date',
        'created_by',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'order_date' => 'date',
        'received_date' => 'date',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(StoreSupplier::class, 'supplier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StorePurchaseOrderItem::class, 'purchase_order_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\User::class, 'created_by');
    }
}

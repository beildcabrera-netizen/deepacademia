<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreInventoryMovement extends Model
{
    use HasFactory;

    protected $table = 'store_inventory_movements';

    protected $fillable = [
        'product_id',
        'variant_id',
        'quantity',
        'type',
        'reason',
        'reference_document',
        'made_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(StoreProduct::class, 'product_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(StoreProductVariant::class, 'variant_id');
    }

    public function madeBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\User::class, 'made_by');
    }
}

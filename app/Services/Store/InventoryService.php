<?php

namespace App\Services\Store;

use App\Models\Store\StoreInventoryMovement;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductVariant;
use App\Models\Store\StoreSale;

class InventoryService
{
    public static function registrarMovimiento(
        StoreProduct $producto,
        int $cantidad,
        string $tipo,
        string $razon,
        ?StoreProductVariant $variante = null,
        ?string $referencia = null
    ): StoreInventoryMovement {
        if ($variante) {
            $tipo === 'exit'
                ? $variante->decrement('stock', $cantidad)
                : $variante->increment('stock', $cantidad);
        } else {
            $tipo === 'exit'
                ? $producto->decrement('stock', $cantidad)
                : $producto->increment('stock', $cantidad);
        }

        return StoreInventoryMovement::create([
            'product_id' => $producto->id,
            'variant_id' => $variante?->id,
            'quantity' => $cantidad,
            'type' => $tipo,
            'reason' => $razon,
            'reference_document' => $referencia,
            'made_by' => auth()->id(),
        ]);
    }

    public static function verificarStock(StoreProduct $producto, int $cantidad, ?StoreProductVariant $variante = null): bool
    {
        $disponible = $variante ? $variante->stock : $producto->stock;

        return $disponible >= $cantidad;
    }

    public static function descontarPorVenta(StoreSale $venta): void
    {
        foreach ($venta->items as $item) {
            $producto = $item->product;
            $variante = $item->variant;

            if ($variante) {
                $variante->decrement('stock', $item->quantity);
            } else {
                $producto->decrement('stock', $item->quantity);
            }

            StoreInventoryMovement::create([
                'product_id' => $producto->id,
                'variant_id' => $variante?->id,
                'quantity' => $item->quantity,
                'type' => 'exit',
                'reason' => 'Venta',
                'reference_document' => $venta->ticket_number,
                'made_by' => $venta->registered_by,
            ]);
        }
    }
}

<?php

namespace App\Services;

use App\Models\Product;
use Carbon\Carbon;

class DynamicPricingService
{
    public function calculate(Product $product): array
    {
        $now = Carbon::now();
        $cutoff = $now->copy()->addDays(7);

        $stocks = $product->stock()->whereNull('deleted_at')->get();

        $totalQty = $stocks->sum('quantity');

        if ($totalQty <= 0) {
            return [
                'dynamic_price' => (float) $product->base_price,
                'base_price' => (float) $product->base_price,
                'total_quantity' => 0,
                'expiring_quantity' => 0,
                'modifier' => 0,
                'notes' => 'No stock — return base price'
            ];
        }

        $expiringQty = $stocks->filter(function ($s) use ($cutoff) {
            return $s->expires_at && $s->expires_at->lessThanOrEqualTo($cutoff);
        })->sum('quantity');

        $modifier = 0.0;
        if ($totalQty < 10) {
            $modifier = 0.30;
        } elseif ($totalQty >= 10 && $totalQty <= 50) {
            $modifier = 0.10;
        } elseif ($totalQty > 100) {
            $modifier = -0.20;
        } else {
            $modifier = 0.0;
        }

        $base = (float) $product->base_price;

        $nonExpQty = $totalQty - $expiringQty;
        $priceAfterModifier = $base * (1 + $modifier);

        $expiringUnitPrice = $priceAfterModifier * 0.75;

        $weightedTotal = ($nonExpQty * $priceAfterModifier) + ($expiringQty * $expiringUnitPrice);
        $dynamicPrice = $weightedTotal / $totalQty;

        $dynamicPrice = round($dynamicPrice, 2);

        return [
            'dynamic_price' => $dynamicPrice,
            'base_price' => round($base, 2),
            'total_quantity' => (int) $totalQty,
            'expiring_quantity' => (int) $expiringQty,
            'modifier' => $modifier,
            'notes' => null
        ];
    }
}

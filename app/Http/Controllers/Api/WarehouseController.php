<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Carbon\Carbon;

class WarehouseController extends Controller
{
    public function report($id)
    {
        $warehouse = Warehouse::with(['stock.product'])->findOrFail($id);

        $now = Carbon::now();
        $cutoff = $now->copy()->addDays(7);

        $products = [];

        foreach ($warehouse->stock()->whereNull('deleted_at')->get() as $stock) {
            $pid = $stock->product->id;
            if (!isset($products[$pid])) {
                $products[$pid] = [
                    'product_id' => $stock->product->id,
                    'name' => $stock->product->name,
                    'sku' => $stock->product->sku,
                    'total_quantity' => 0,
                    'near_expiring_quantity' => 0,
                    'stock_entries' => []
                ];
            }

            $products[$pid]['total_quantity'] += $stock->quantity;
            if ($stock->expires_at && $stock->expires_at->lessThanOrEqualTo($cutoff)) {
                $products[$pid]['near_expiring_quantity'] += $stock->quantity;
            }

            $products[$pid]['stock_entries'][] = [
                'stock_id' => $stock->id,
                'quantity' => $stock->quantity,
                'expires_at' => $stock->expires_at ? $stock->expires_at->toDateTimeString() : null
            ];
        }

        $productList = array_values($products);

        $totalAll = array_sum(array_column($productList, 'total_quantity'));
        $totalNearExp = array_sum(array_column($productList, 'near_expiring_quantity'));
        $efficiency = $totalAll > 0 ? round(100 - ($totalNearExp / $totalAll * 100), 2) : 100.0;

        return response()->json([
            'warehouse' => [
                'id' => $warehouse->id,
                'name' => $warehouse->name,
                'latitude' => $warehouse->latitude,
                'longitude' => $warehouse->longitude,
            ],
            'summary' => [
                'total_products' => count($productList),
                'total_quantity' => $totalAll,
                'near_expiring_total' => $totalNearExp,
                'efficiency_score' => $efficiency
            ],
            'products' => $productList
        ]);
    }
}

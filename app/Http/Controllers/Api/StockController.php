<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockStoreRequest;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function store(StockStoreRequest $request)
    {
        $productId = $request->product_id;
        $warehouseId = $request->warehouse_id;
        $quantity = (int)$request->quantity;
        $expiresAt = $request->expires_at ? \Carbon\Carbon::parse($request->expires_at) : null;

        $stock = Stock::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->where(function($q) use ($expiresAt) {
                if ($expiresAt) {
                    $q->where('expires_at', $expiresAt);
                } else {
                    $q->whereNull('expires_at');
                }
            })
            ->first();

        if ($stock) {
            $stock->quantity = $quantity;
            $stock->expires_at = $expiresAt;
            $stock->save();
        } else {
            $stock = Stock::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => $quantity,
                'expires_at' => $expiresAt
            ]);
        }

        return response()->json([
            'message' => 'Stock saved.',
            'stock' => $stock
        ], 201);
    }
}

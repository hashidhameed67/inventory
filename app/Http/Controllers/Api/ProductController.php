<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\DynamicPricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $pricing;

    public function __construct(DynamicPricingService $pricing)
    {
        $this->pricing = $pricing;
    }

    public function index(Request $request)
    {
        $products = Product::with(['stock'])->paginate(25);

        $data = $products->through(function ($product) {
            $pricing = $this->pricing->calculate($product);
            return [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'description' => $product->description,
                'base_price' => (float) $product->base_price,
                'dynamic_price' => $pricing['dynamic_price'],
                'pricing_breakdown' => $pricing,
                'total_quantity' => $pricing['total_quantity']
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage()
            ]
        ]);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Stock;
use App\Services\DynamicPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class DynamicPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_dynamic_price_weights_expiring_units()
    {
        $product = Product::create(['name'=>'T','base_price'=>100]);

        Stock::create(['product_id'=>$product->id,'warehouse_id'=>1,'quantity'=>5,'expires_at'=>null]);
        Stock::create(['product_id'=>$product->id,'warehouse_id'=>1,'quantity'=>5,'expires_at'=>Carbon::now()->addDays(3)]);

        $service = new DynamicPricingService();
        $res = $service->calculate($product);

        $this->assertEquals(10, $res['total_quantity']);
        $this->assertEquals(96.25, $res['dynamic_price']);
    }
}

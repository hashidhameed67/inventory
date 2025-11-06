<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;
use Carbon\Carbon;

class StockSeeder extends Seeder
{
    public function run()
    {
        Stock::create(['product_id'=>1,'warehouse_id'=>1,'quantity'=>5,'expires_at'=>null]);
        Stock::create(['product_id'=>1,'warehouse_id'=>2,'quantity'=>8,'expires_at'=>null]);
        Stock::create(['product_id'=>2,'warehouse_id'=>1,'quantity'=>120,'expires_at'=>null]);
        Stock::create(['product_id'=>3,'warehouse_id'=>2,'quantity'=>30,'expires_at'=>Carbon::now()->addDays(3)]);
        Stock::create(['product_id'=>3,'warehouse_id'=>1,'quantity'=>20,'expires_at'=>Carbon::now()->addDays(30)]);
    }
}

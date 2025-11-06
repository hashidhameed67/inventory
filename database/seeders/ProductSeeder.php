<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create(['sku'=>'SKU-001','name'=>'Widget A','description'=>'Basic widget','base_price'=>100]);
        Product::create(['sku'=>'SKU-002','name'=>'Widget B','description'=>'Advanced widget','base_price'=>250]);
        Product::create(['sku'=>'SKU-003','name'=>'Perishable X','description'=>'Perishable good','base_price'=>50]);
    }
}

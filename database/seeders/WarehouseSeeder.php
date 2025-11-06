<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WarehouseSeeder extends Seeder
{
    public function run()
    {
        Warehouse::create(['name'=>'Main Warehouse','latitude'=>12.9716,'longitude'=>77.5946,'address'=>'Bengaluru']);
        Warehouse::create(['name'=>'Cold Storage','latitude'=>11.0168,'longitude'=>76.9558,'address'=>'Coimbatore']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stock extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'stock';

    protected $fillable = ['product_id','warehouse_id','quantity','expires_at'];

    protected $dates = ['expires_at'];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }
}

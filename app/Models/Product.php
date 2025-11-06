<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['sku','name','description','base_price'];

    public function stock()
    {
        return $this->hasMany(\App\Models\Stock::class);
    }

    public function totalQuantity()
    {
        return $this->stock()->whereNull('deleted_at')->sum('quantity');
    }
}

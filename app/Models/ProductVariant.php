<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = ['name', 'value', 'sku', 'price', 'stock_qty', 'product_id'];

    public function product()    { return $this->belongsTo(Product::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class, 'variant_id'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'compare_at', 'sku',
        'stock_qty', 'status', 'category_id',
    ];

    protected function casts(): array
    {
        return ['price' => 'integer', 'compare_at' => 'integer', 'stock_qty' => 'integer'];
    }

    public function category()  { return $this->belongsTo(Category::class); }
    public function images()    { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function variants()  { return $this->hasMany(ProductVariant::class); }
    public function orderItems(){ return $this->hasMany(OrderItem::class); }

    public function scopeActive($query) { return $query->where('status', 'ACTIVE'); }
}

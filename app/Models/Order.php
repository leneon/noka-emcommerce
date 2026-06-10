<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'status', 'status_comment', 'total',
        'customer_id', 'assigned_closer_id', 'assigned_courier_id', 'assigned_service_id',
        'applied_discount_code', 'discount_amount',
    ];

    protected function casts(): array { return ['total' => 'integer', 'discount_amount' => 'integer']; }

    public function customer()        { return $this->belongsTo(Customer::class); }
    public function items()           { return $this->hasMany(OrderItem::class); }
    public function logs()            { return $this->hasMany(OrderStatusLog::class)->orderBy('created_at'); }
    public function assignedCloser()  { return $this->belongsTo(User::class, 'assigned_closer_id'); }
    public function assignedCourier() { return $this->belongsTo(User::class, 'assigned_courier_id'); }
    public function assignedService() { return $this->belongsTo(User::class, 'assigned_service_id'); }
}

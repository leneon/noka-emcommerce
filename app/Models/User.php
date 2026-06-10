<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'full_name', 'email', 'password', 'role_id', 'worker_status', 'lat', 'lng',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'lat' => 'float',
            'lng' => 'float',
        ];
    }

    public function role()        { return $this->belongsTo(Role::class); }
    public function closerOrders()  { return $this->hasMany(Order::class, 'assigned_closer_id'); }
    public function courierOrders() { return $this->hasMany(Order::class, 'assigned_courier_id'); }
    public function serviceOrders() { return $this->hasMany(Order::class, 'assigned_service_id'); }
    public function orderStatusLogs() { return $this->hasMany(OrderStatusLog::class, 'changed_by_user_id'); }

    public function hasPermission(string $code): bool
    {
        if (!$this->role) return false;
        return $this->role->permissions()->where('code', $code)->exists();
    }
}

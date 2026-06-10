<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'active', 'starts_at', 'ends_at',
        'usage_limit', 'used_count', 'min_order_total',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function isValid(int $subtotal = 0): bool
    {
        if (!$this->active) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->ends_at && now()->gt($this->ends_at)) return false;
        if ($this->min_order_total && $subtotal < $this->min_order_total) return false;
        return true;
    }

    public function computeAmount(int $subtotal): int
    {
        if ($this->type === 'PERCENT') {
            return (int) floor($subtotal * $this->value / 100);
        }
        return (int) $this->value;
    }
}

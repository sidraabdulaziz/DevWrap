<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order', 'max_uses', 'used_count',
        'starts_at', 'expires_at', 'is_active',
    ];
    protected function casts(): array {
        return [
            'value' => 'decimal:2', 'min_order' => 'decimal:2',
            'is_active' => 'boolean',
            'starts_at' => 'datetime', 'expires_at' => 'datetime',
        ];
    }

    public function isValid(float $subtotal): array
    {
        if (!$this->is_active) return [false, 'Coupon is inactive.'];
        if ($this->starts_at && now()->lt($this->starts_at)) return [false, 'Coupon not started yet.'];
        if ($this->expires_at && now()->gt($this->expires_at)) return [false, 'Coupon expired.'];
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) return [false, 'Coupon usage limit reached.'];
        if ($subtotal < $this->min_order) return [false, 'Minimum order Rs. '.number_format($this->min_order,0).' required.'];
        return [true, null];
    }

    public function discountAmount(float $subtotal): float
    {
        if ($this->type === 'percent') {
            return round($subtotal * ($this->value / 100), 2);
        }
        return min((float)$this->value, $subtotal);
    }
}

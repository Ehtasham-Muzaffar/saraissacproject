<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_uses',
        'uses',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Check if the coupon is valid.
     */
    public function isValid($orderTotal = 0)
    {
        if (!$this->is_active) return false;
        
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        
        if ($this->max_uses && $this->uses >= $this->max_uses) return false;
        
        if ($this->min_order_amount && $orderTotal < $this->min_order_amount) return false;

        return true;
    }

    /**
     * Calculate the discount amount based on an order total.
     */
    public function calculateDiscount($orderTotal)
    {
        if (!$this->isValid($orderTotal)) {
            return 0;
        }

        if ($this->type === 'fixed') {
            return min($this->value, $orderTotal);
        }

        if ($this->type === 'percentage') {
            return ($this->value / 100) * $orderTotal;
        }

        return 0;
    }
}

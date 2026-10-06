<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'status',
        'payment_method',
        'payment_status',
        'transaction_id',
        'sender_name',
        'sender_number',
        'paid_amount',
        'screenshot',
        'verified_by',
        'verified_at',
        'subtotal',
        'shipping_cost',
        'tax_amount',
        'discount',
        'total',
        'shipping_address',
        'shipping_city',
        'shipping_province',
        'notes',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

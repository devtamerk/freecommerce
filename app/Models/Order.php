<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'email',
        'phone',
        'address',
        'city',
        'district',
        'note',
        'billing_type',
        'billing_name',
        'billing_tax_id',
        'billing_tax_office',
        'billing_address',
        'billing_city',
        'billing_district',
        'status',
        'subtotal_amount',
        'shipping_amount',
        'total_amount',
        'currency',
        'payment_method',
        'payment_status',
        'shipping_carrier',
        'tracking_code',
        'tracking_url',
        'shipped_at',
        'placed_at',
    ];

    protected $casts = [
        'subtotal_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'placed_at' => 'datetime',
        'shipped_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

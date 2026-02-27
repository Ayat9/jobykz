<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'number', 'customer_name', 'company_name', 'phone', 'email',
        'city', 'address', 'comment',
        'total_boxes', 'total_units', 'total_weight_kg', 'total_volume_m3',
        'subtotal', 'status',
    ];

    protected $casts = [
        'total_boxes' => 'integer',
        'total_units' => 'integer',
        'total_weight_kg' => 'decimal:2',
        'total_volume_m3' => 'decimal:6',
        'subtotal' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalWeightTonnesAttribute(): float
    {
        return (float) $this->total_weight_kg / 1000;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id',
        'product_name_snapshot', 'sku_snapshot', 'price_per_box_snapshot',
        'boxes', 'units_per_box_snapshot', 'total_units',
        'box_weight_kg_snapshot', 'total_weight_kg',
        'box_volume_m3_snapshot', 'total_volume_m3',
        'line_total',
    ];

    protected $casts = [
        'boxes' => 'integer',
        'units_per_box_snapshot' => 'integer',
        'total_units' => 'integer',
        'price_per_box_snapshot' => 'decimal:2',
        'total_weight_kg' => 'decimal:2',
        'box_volume_m3_snapshot' => 'decimal:6',
        'total_volume_m3' => 'decimal:6',
        'line_total' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

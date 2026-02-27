<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'description',
        'price_per_box', 'units_per_box',
        'box_length_cm', 'box_width_cm', 'box_height_cm', 'box_weight_kg',
        'images', 'is_active',
    ];

    protected $casts = [
        'price_per_box' => 'decimal:2',
        'units_per_box' => 'integer',
        'box_length_cm' => 'decimal:2',
        'box_width_cm' => 'decimal:2',
        'box_height_cm' => 'decimal:2',
        'box_weight_kg' => 'decimal:2',
        'images' => 'array',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getBoxVolumeM3Attribute(): float
    {
        if ($this->box_length_cm && $this->box_width_cm && $this->box_height_cm) {
            return (float) $this->box_length_cm * (float) $this->box_width_cm * (float) $this->box_height_cm / 1_000_000;
        }
        return 0.0;
    }
}

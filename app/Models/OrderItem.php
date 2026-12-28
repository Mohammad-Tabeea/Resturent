<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'food_id',
        'food_size_id',
        'food_name_snapshot',
        'size_name_snapshot',
        'customizations_snapshot',
        'special_instructions',
        'quantity',
        'unit_price',
        'line_total',
    ];

    protected $casts = [
        'customizations_snapshot' => 'array',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function foodSize(): BelongsTo
    {
        return $this->belongsTo(FoodSize::class);
    }
}

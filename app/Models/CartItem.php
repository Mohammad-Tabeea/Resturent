<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'food_id',
        'food_size_id',
        'quantity',
        'customizations',
        'special_instructions',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'customizations' => 'array',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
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

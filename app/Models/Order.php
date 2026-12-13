<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'type', 'restaurant_table_id', 'total', 'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'discount_percentage',
        'is_active',
        'start_date',
        'end_date',
        'image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function foods()
    {
        return $this->belongsToMany(
            Food::class,
            'food_offer'
        );
    }

    // مجموع أسعار الأطعمة
    public function getOriginalPriceAttribute()
    {
        return $this->foods->sum('price');
    }

    // السعر النهائي بعد الخصم
    public function getFinalPriceAttribute()
    {
        return round(
            $this->original_price *
            (1 - $this->discount_percentage / 100),
            2
        );
    }
}
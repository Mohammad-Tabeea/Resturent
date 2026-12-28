<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'calories',
        'preparation_time',
        'is_featured',
        'is_available',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(FoodImage::class);
    }

    public function sizes()
    {
        return $this->hasMany(FoodSize::class);
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'food_offer');
    }

    /**
     * The single offer currently applicable to this food item.
     * Offer activation is explicit; dates only determine when it expires.
     */
    public function activeOffer()
    {
        $now = now();

        return $this->offers()
            ->where('offers.is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('offers.start_date')
                    ->orWhere('offers.start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('offers.end_date')
                    ->orWhere('offers.end_date', '>=', $now);
            })
            ->orderByDesc('offers.created_at');
    }
}

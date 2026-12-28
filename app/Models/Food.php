<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'image', 'calories',
        'preparation_time', 'is_featured', 'is_available',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(FoodImage::class); }
    public function sizes() { return $this->hasMany(FoodSize::class); }
    public function offers() { return $this->belongsToMany(Offer::class, 'food_offer'); }

    public function activeOffers()
    {
        $now = now();

        return $this->offers()
            ->where('offers.is_active', true)
            ->whereNotNull('offers.start_date')
            ->where('offers.start_date', '<=', $now)
            ->whereNotNull('offers.end_date')
            ->where('offers.end_date', '>', $now)
            ->orderByDesc('offers.activated_at');
    }

    public function getActiveOfferAttribute(): ?Offer
    {
        if ($this->relationLoaded('activeOffers')) {
            return $this->getRelation('activeOffers')->first();
        }

        return $this->activeOffers()->first();
    }
}

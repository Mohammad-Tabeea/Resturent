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
        return $this->belongsToMany(
            Offer::class,
            'food_offer'
        );
    }
}

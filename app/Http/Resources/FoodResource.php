<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $this->image,

            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ],

            'sizes' => $this->sizes,
            'images' => $this->images,

            'is_featured' => $this->is_featured,
            'is_available' => $this->is_available,
        ];
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}

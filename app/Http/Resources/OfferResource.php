<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'discount_percentage' => $this->discount_percentage,
            'is_active' => $this->is_active,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'activated_at' => $this->activated_at,
            'activated_by' => $this->activated_by,
            'cancelled_at' => $this->cancelled_at,
            'cancelled_by' => $this->cancelled_by,
            'original_price' => $this->original_price,
            'final_price' => $this->final_price,
            'foods' => FoodResource::collection($this->whenLoaded('foods')),
            'image' => $this->image,
        ];
    }
}

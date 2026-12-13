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

            'discount_percentage' =>
                $this->discount_percentage,

            'original_price' =>
                $this->original_price,

            'final_price' =>
                $this->final_price,

            'foods' =>
                FoodResource::collection(
                    $this->whenLoaded('foods')
                ),

            'image' => $this->image,
        ];
    }
}
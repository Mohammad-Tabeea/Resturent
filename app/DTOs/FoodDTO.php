<?php

namespace App\DTOs;

class FoodDTO
{
    public function __construct(
        public  int $category_id,
        public  string $name,
        public  ?string $description,
        public  float $price,
        public  ?string $image,
        public  ?int $calories,
        public  ?int $preparation_time,
        public  bool $is_featured,
        public  bool $is_available,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            category_id: $data['category_id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            price: $data['price'],
            image: $data['image'] ?? null,
            calories: $data['calories'] ?? null,
            preparation_time: $data['preparation_time'] ?? null,
            is_featured: $data['is_featured'] ?? false,
            is_available: $data['is_available'] ?? true,
        );
    }
}
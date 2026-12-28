<?php

namespace App\DTOs;

class OfferDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly float $discount_percentage,
        public readonly ?string $end_date,
        public readonly ?string $image,
        public readonly array $foods
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            discount_percentage: (float) $data['discount_percentage'],
            end_date: $data['end_date'],
            image: $data['image'] ?? null,
            foods: $data['foods'] ?? [],
        );
    }
}

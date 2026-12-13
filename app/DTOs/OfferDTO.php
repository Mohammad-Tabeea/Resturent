<?php

namespace App\DTOs;

class OfferDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly float $discount_percentage,
        public readonly bool $is_active,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?string $image,
        public readonly array $foods
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            discount_percentage: $data['discount_percentage'],
            is_active: $data['is_active'] ?? true,
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            image: $data['image'] ?? null,
            foods: $data['foods'] ?? [],
        );
    }
}
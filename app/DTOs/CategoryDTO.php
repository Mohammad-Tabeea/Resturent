<?php

namespace App\DTOs;

class CategoryDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $image,
        public readonly bool $is_active,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            image: $data['image'] ?? null,
            is_active: $data['is_active'] ?? true,
        );
    }
}

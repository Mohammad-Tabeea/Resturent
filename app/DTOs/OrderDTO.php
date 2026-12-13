<?php

namespace App\DTOs;


class OrderDTO
{
    public function __construct(
        public string $type,
        public ?int $table_id = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['type'],
            $data['table_id'] ?? null
        );
    }
}
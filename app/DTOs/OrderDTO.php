<?php

namespace App\DTOs;

class OrderDTO
{
    public function __construct(
        public readonly string $type,
        public readonly string $customer_name,
        public readonly string $customer_phone,
        public readonly ?string $delivery_address = null,
        public readonly ?int $table_id = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'],
            customer_name: $data['customer_name'],
            customer_phone: $data['customer_phone'],
            delivery_address: $data['delivery_address'] ?? null,
            table_id: isset($data['table_id']) ? (int) $data['table_id'] : null,
        );
    }
}

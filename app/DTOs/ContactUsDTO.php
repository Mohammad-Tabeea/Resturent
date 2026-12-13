<?php

namespace App\DTOs;

class ContactUsDTO
{
    public function __construct(
        public string $address,
        public string $phone,
        public string $email,
        public string $start_working_hours,
        public string $end_working_hours,
        public ?string $google_map = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            address: $data['address'],
            phone: $data['phone'],
            email: $data['email'],
            start_working_hours: $data['start_working_hours'],
            end_working_hours: $data['end_working_hours'],
            google_map: $data['google_map'] ?? null
        );
    }
}
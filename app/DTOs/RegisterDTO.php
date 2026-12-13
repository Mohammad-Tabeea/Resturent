<?php

namespace App\DTOs;


class RegisterDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $password
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['password']
        );
    }
}
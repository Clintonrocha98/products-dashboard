<?php

namespace App\DTO;

class CustomerDTO
{
    public function __construct(
        public int $id,
        public string $email,
        public string $firstName,
        public string $lastName,
        public ?string $phone,
    ) {
    }

    public static function make(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            firstName: $data['first_name'] ?? '',
            lastName: $data['last_name'] ?? '',
            phone: $data['phone'] ?? null,
        );
    }
}

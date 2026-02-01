<?php

namespace App\DTO;

final readonly class UserResponseDTO
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public array $phoneNumbers,
        public string $country,
        public string $createdAt,
    ) {}
}

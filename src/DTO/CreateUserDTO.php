<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateUserDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 100)]
        public string $firstName,

        #[Assert\NotBlank]
        #[Assert\Length(max: 100)]
        public string $lastName,

        #[Assert\Count(min: 1)]
        #[Assert\All([
            new Assert\NotBlank(),
            new Assert\Regex('/^\+\d{10,15}$/')
        ])]
        public string $phoneNumbers,
    ) {}
}
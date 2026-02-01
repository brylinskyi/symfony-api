<?php

namespace App\Message;

use App\DTO\CreateUserDTO;

final readonly class CreateUserMessage
{
    public function __construct(
        public CreateUserDTO $dto,
        public ?string $ip,
    ) {}
}

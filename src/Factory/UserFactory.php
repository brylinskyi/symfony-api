<?php

namespace App\Factory;

use App\DTO\CreateUserDTO;
use App\Entity\User;

final class UserFactory
{
    public function create(
        CreateUserDTO $dto,
        string $ip,
        string $country,
    ): User {
        $user = new User();

        $user->setFirstName($dto->firstName);
        $user->setLastName($dto->lastName);
        $user->setPhoneNumbers($dto->phoneNumbers);
        $user->setIpAddress($ip);
        $user->setCountry($country);

        return $user;
    }
}
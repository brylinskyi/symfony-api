<?php

namespace App\Tests\Factory;

use App\DTO\CreateUserDTO;
use App\Factory\UserFactory;
use PHPUnit\Framework\TestCase;

final class UserFactoryTest extends TestCase
{
    public function testCreatesUserCorrectly(): void
    {
        $dto = new CreateUserDTO(
            'Ivan',
            'Bodnar',
            ['+380991234567'],
        );

        $factory = new UserFactory();

        $user = $factory->create(
            $dto,
            '127.0.0.1',
            'UA',
        );

        $this->assertSame('Ivan', $user->getFirstName());
        $this->assertSame('Bodnar', $user->getLastName());
        $this->assertSame('UA', $user->getCountry());
        $this->assertSame(['+380991234567'],$user->getPhoneNumbers());
    }
}
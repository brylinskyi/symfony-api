<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CreateUserTest extends WebTestCase
{
    public function testCreateUser(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/users',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'firstName' => 'Test',
                'lastName'  => 'User',
                'phoneNumbers' => ['+380991234567']
            ]),
        );

        $this->assertResponseStatusCodeSame(202);
    }

    public function testValidationFails(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            'api/users',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([]),
        );

        $this->assertResponseStatusCodeSame(422);
    }
}
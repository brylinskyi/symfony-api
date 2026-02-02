<?php

namespace App\Tests\Service;

use App\Service\GeoIpService;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

final class GeoIpServiceTest extends TestCase
{
    public function testReturnsCountryCode(): void
    {
        $response = $this->createMock(ResponseInterface::class);

        $response->method('toArray')
            ->willReturn(['country_code' => 'UA']);

        $client = $this->createMock(HttpClientInterface::class);

        $client->method('request')
            ->willReturn($response);

        $service = new GeoIpService($client);

        $country = $service->getCountryByIp('127.0.0.1');

        $this->assertSame('UA', $country);
    }
}
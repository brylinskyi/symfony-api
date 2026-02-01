<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

final class GeoIpService
{
    const BASE_URL = 'https://www.iplocate.io/api/lookup';
    const TIMEOUT = 3;

    public function __construct(
        private HttpClientInterface $client,
    ) {}

    public function getCountryByIp(string $ip): ?string
    {
        try {
            $response = $this->client->request(
                'GET',
                self::BASE_URL."/{$ip}",
                [
                    'timeout' => self::TIMEOUT,
                ]
            );

            $data = $response->toArray();

            return $data['country_code'];
        } catch (\Throwable $e) {
            return null;
        }
    }
}

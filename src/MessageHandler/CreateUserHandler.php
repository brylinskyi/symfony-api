<?php

namespace App\MessageHandler;

use App\Factory\UserFactory;
use App\Message\CreateUserMessage;
use App\Service\GeoIpService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class CreateUserHandler
{
    private const DEFAULT_IP = '0.0.0.0';
    private const DEFAULT_COUNTRY_CODE = 'XX';

    public function __construct(
        private EntityManagerInterface $em,
        private GeoIpService $geoIp,
        private UserFactory $factory,
    ) {}

    public function __invoke(CreateUserMessage $message): void
    {     
        $ip = $message->ip ?? self::DEFAULT_IP;
        $country = $this->geoIp->getCountryByIp($ip) ?? self::DEFAULT_COUNTRY_CODE;

        $user = $this->factory->create(
            $message->dto, 
            $ip, 
            $country
        );

        $this->em->persist($user);
        $this->em->flush();
    }
}

<?php

namespace App\MessageHandler;

use App\Entity\User;
use App\Message\CreateUserMessage;
use App\Service\GeoIpService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class CreateUserHandler
{
    const DEFAULT_IP = '0.0.0.0';
    const DEFAULT_COUNTRY_CODE = 'XX';

    public function __construct(
        private EntityManagerInterface $em,
        private GeoIpService $geoIp,
    ) {}

    public function __invoke(CreateUserMessage $message): void
    {
        $dto = $message->dto;

        $user = new User();

        $user->setFirstName($dto->firstName);
        $user->setLastName($dto->lastName);
        $user->setPhoneNumbers($dto->phoneNumbers);
        $user->setIpAddress($message->ip ?? self::DEFAULT_IP);

        $country = $this->geoIp->getCountryByIp($user->getIpAddress()) ?? self::DEFAULT_COUNTRY_CODE;
        $user->setCountry($country);

        $this->em->persist($user);
        $this->em->flush();
    }
}

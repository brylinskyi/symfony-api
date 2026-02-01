<?php

namespace App\MessageHandler;

use App\Entity\User;
use App\Message\CreateUserMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class CreateUserHandler
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(CreateUserMessage $message): void
    {
        $dto = $message->dto;

        $user = new User();

        $user->setFirstName($dto->firstName);
        $user->setLastName($dto->lastName);
        $user->setPhoneNumbers($dto->phoneNumbers);
        $user->setIpAddress($message->ip ?? '0.0.0.0');
        $user->setCountry('XX');

        $this->em->persist($user);
        $this->em->flush();
    }
}

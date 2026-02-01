<?php

namespace App\Controller;

use App\DTO\CreateUserDTO;
use App\Message\CreateUserMessage;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Routing\Attribute\Route;

final class CreateUserController
{
    public function __construct(
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private MessageBusInterface $bus,
    ) {}

    #[Route('/api/users', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        $dto = $this->serializer->deserialize(
            $request->getContent(),
            CreateUserDTO::class,
            'json'
        );

        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            return new JsonResponse($errors, 422);
        }

        $this->bus->dispatch(
            new CreateUserMessage(
                $dto,
                $request->getClientIp()
            )
        );

        return new JsonResponse([], 202);
    }
}
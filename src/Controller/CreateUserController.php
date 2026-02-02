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
use OpenApi\Attributes as OA;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Component\Serializer\Exception\ExceptionInterface;

final class CreateUserController
{
    public function __construct(
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private MessageBusInterface $bus,
    ) {}

    #[OA\Post(
        path: "/api/users",
        summary: "Create user",
        tags: ['Users'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: new Model(type: CreateUserDTO::class)
            )
        ),
        responses: [
            new OA\Response(
                response: 202,
                description: "User accepted for async processing"
            ),
            new OA\Response(
                response: 422,
                description: "Validation error"
            )
        ]
    )]
    #[Route('/api/users', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $dto = $this->serializer->deserialize(
                $request->getContent(),
                CreateUserDTO::class,
                'json'
            );
        } catch (ExceptionInterface $e) {
            return new JsonResponse(
                ['error' => 'Invalid request body'],
                422
            );
        }        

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
<?php

namespace App\Controller;

use App\Entity\User;
use App\Enum\UserSortField;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\DTO\UserResponseDTO;
use OpenApi\Attributes as OA;

final class GetUsersController
{
    #[OA\Get(
        path: "/api/users",
        summary: "List users with sorting",
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: "sort",
                in: "query",
                schema: new OA\Schema(type: "string"),
                example: "createdAt"
            ),
            new OA\Parameter(
                name: "direction",
                in: "query",
                schema: new OA\Schema(type: "string"),
                example: "DESC"
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Users list"
            )
        ]
    )]
    #[Route('/api/users', methods: ['GET'])]
    public function __invoke(
        Request $request,
        UserRepository $repo,
    ): JsonResponse {
        $sort = $request->query->get('sort', UserSortField::CreatedAt->value);
        $direction = strtoupper($request->query->get('direction', 'ASC'));
        
        $sortField = UserSortField::tryFrom($sort) ?? UserSortField::CreatedAt;
        $direction = $direction === 'DESC' ? 'DESC' : 'ASC';

        $users = $repo->findAllSorted(
            $sortField,
            $direction
        );

        $data = array_map(
            fn(User $user) => new UserResponseDTO(
                $user->getId()->toRfc4122(),
                $user->getFirstName(),
                $user->getLastName(),
                $user->getPhoneNumbers(),
                $user->getCountry(),
                $user->getCreatedAt()->format(DATE_ATOM),
            ),
            $users
        );

        return new JsonResponse($data);  
    }
}
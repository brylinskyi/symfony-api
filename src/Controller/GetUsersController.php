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
    private const MAX_LIMIT = 100;
    private const DEFAULT = 20;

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
            ),
            new OA\Parameter(
                name: "page",
                in: "query",
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "limit",
                in: "query",
                schema: new OA\Schema(type: "integer", example: 20)
            ),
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

        $limit = min (
            (int) $request->query->get('limit', self::DEFAULT),
            self::MAX_LIMIT
        );

        $page = max(
            (int) $request->query->get('page', 1),
            1
        );

        $offset = ($page - 1) * $limit;

        $users = $repo->findAllSorted(
            $sortField,
            $direction,
            $limit,
            $offset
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

        $total = $repo->countAll();

        return new JsonResponse([
            'data' => $data,
            'meta' => [
                'page'  => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit),
            ],
        ]);  
    }
}
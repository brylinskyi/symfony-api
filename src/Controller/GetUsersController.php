<?php

namespace App\Controller;

use App\Entity\User;
use App\Enum\UserSortField;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\DTO\UserResponseDTO;

#[Route('/api/users', methods: ['GET'])]
final class GetUsersController
{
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
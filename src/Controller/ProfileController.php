<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\ValidationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/profile', name: 'api_profile_')]
class ProfileController extends ApiController
{
    public function __construct(
        SerializerInterface $serializer,
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
        private ValidationService $validationService
    ) {
        parent::__construct($serializer);
    }

    #[Route('', name: 'show', methods: ['GET'])]
    public function show(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        if (!$user) {
            return $this->respondUnauthorized('User not authenticated');
        }
        
        return $this->respondWithSuccess('Profile retrieved successfully', $user);
    }

    #[Route('', name: 'update', methods: ['PUT'])]
    public function update(Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        if (!$user) {
            return $this->respondUnauthorized('User not authenticated');
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['name'])) {
            if ($error = $this->validationService->validateName($data['name'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
            $user->setName($data['name']);
        }
        
        if (isset($data['email'])) {
            if ($error = $this->validationService->validateEmail($data['email'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
            $user->setEmail($data['email']);
        }
        
        if (isset($data['password'])) {
            if ($error = $this->validationService->validatePassword($data['password'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
            $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
            $user->setPassword($hashedPassword);
        }
        
        // Note: role cannot be changed through profile endpoint (only through /api/users/{id} by admin)
        // Note: If email is changed, current JWT token will become invalid. User must login again.
        
        $this->entityManager->flush();
        
        return $this->respondWithSuccess('Profile updated successfully', $user);
    }
}


<?php

namespace App\Controller;

use App\Entity\User;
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
        private UserPasswordHasherInterface $passwordHasher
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

    #[Route('/password', name: 'update_password', methods: ['PUT'])]
    public function updatePassword(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        
        if (!$user) {
            return $this->respondUnauthorized('User not authenticated');
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['password'])) {
            return $this->setStatusCode(400)->respondWithErrors('Missing required field: password');
        }
        
        if (empty($data['password'])) {
            return $this->setStatusCode(400)->respondWithErrors('Password cannot be empty');
        }
        
        // Hash and set the new password
        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
        $user->setPassword($hashedPassword);
        
        $this->entityManager->flush();
        
        return $this->respondWithSuccess('Password updated successfully');
    }
}


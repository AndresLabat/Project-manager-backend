<?php

namespace App\Controller;

use App\Manager\UserManager;
use App\Service\ValidationService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/users', name: 'api_users_')]
class UserController extends ApiController
{
    public function __construct(
        SerializerInterface $serializer,
        private UserManager $userManager,
        private ValidationService $validationService,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct($serializer);
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index()
    {
        $users = $this->userManager->findAll();
        
        return $this->respondWithSuccess('Users retrieved successfully', $users, [], true);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id)
    {
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->respondNotFound('User not found');
        }
        
        return $this->respondWithSuccess('User retrieved successfully', $user, [], true);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['name']) || !isset($data['email']) || !isset($data['role']) || !isset($data['password'])) {
            return $this->setStatusCode(400)->respondWithErrors('Missing required fields: name, email, role, password');
        }
        
        if ($error = $this->validationService->validateEmail($data['email'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        if ($error = $this->validationService->validateName($data['name'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        if ($error = $this->validationService->validateRole($data['role'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        if ($error = $this->validationService->validatePassword($data['password'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        // Hash password before passing to manager
        $user = new \App\Entity\User();
        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
        $data['password'] = $hashedPassword;
        
        try {
            $user = $this->userManager->create($data);
            
            return $this->respondCreated($user, 'User created successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error creating user: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->respondNotFound('User not found');
        }
        
        $data = json_decode($request->getContent(), true);
        
        // Prevent password updates through this endpoint
        // Users can only change their own password via /api/profile/password
        if (isset($data['password'])) {
            return $this->setStatusCode(400)->respondWithErrors('Password cannot be updated through this endpoint. Use /api/profile/password to change your own password.');
        }
        
        if (isset($data['email'])) {
            if ($error = $this->validationService->validateEmail($data['email'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['name'])) {
            if ($error = $this->validationService->validateName($data['name'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['role'])) {
            if ($error = $this->validationService->validateRole($data['role'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        try {
            $user = $this->userManager->update($user, $data);
            
            return $this->respondWithSuccess('User updated successfully', $user);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error updating user: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->respondNotFound('User not found');
        }
        
        try {
            $this->userManager->delete($user);
            
            return $this->respondWithSuccess('User deleted successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error deleting user: ' . $e->getMessage());
        }
    }
}


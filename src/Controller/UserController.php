<?php

namespace App\Controller;

use App\Manager\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users', name: 'api_users_')]
class UserController extends AbstractController
{
    public function __construct(
        private UserManager $userManager
    ) {
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $users = $this->userManager->findAll();
        $serializedUsers = array_map([$this, 'serializeUser'], $users);
        
        return $this->json([
            'success' => true,
            'data' => $serializedUsers
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        return $this->json([
            'success' => true,
            'data' => $this->serializeUser($user)
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['name']) || !isset($data['email']) || !isset($data['role'])) {
            return $this->json([
                'success' => false,
                'message' => 'Missing required fields: name, email, role'
            ], 400);
        }
        
        try {
            $user = $this->userManager->create($data);
            
            return $this->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $this->serializeUser($user)
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error creating user: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        $data = json_decode($request->getContent(), true);
        
        try {
            $user = $this->userManager->update($user, $data);
            
            return $this->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $this->serializeUser($user)
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error updating user: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->userManager->find($id);
        
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        try {
            $this->userManager->delete($user);
            
            return $this->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error deleting user: ' . $e->getMessage()
            ], 500);
        }
    }

    private function serializeUser(\App\Entity\User $user): array
    {
        $projects = [];
        foreach ($user->getProjects() as $project) {
            $projects[] = [
                'id' => $project->getId(),
                'name' => $project->getName(),
            ];
        }

        $tasks = [];
        foreach ($user->getTasks() as $task) {
            $tasks[] = [
                'id' => $task->getId(),
                'title' => $task->getTitle(),
            ];
        }

        return [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'role' => $user->getRole(),
            'projects' => $projects,
            'tasks' => $tasks,
        ];
    }
}


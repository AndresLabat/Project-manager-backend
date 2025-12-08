<?php

namespace App\Controller;

use App\Manager\ProjectManager;
use App\Manager\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/projects', name: 'api_projects_')]
class ProjectController extends AbstractController
{
    public function __construct(
        private ProjectManager $projectManager,
        private UserManager $userManager
    ) {
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $projects = $this->projectManager->findAll();
        $serializedProjects = array_map([$this, 'serializeProject'], $projects);
        
        return $this->json([
            'success' => true,
            'data' => $serializedProjects
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        return $this->json([
            'success' => true,
            'data' => $this->serializeProject($project)
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['name'])) {
            return $this->json([
                'success' => false,
                'message' => 'Missing required field: name'
            ], 400);
        }
        
        try {
            $project = $this->projectManager->create($data);
            
            return $this->json([
                'success' => true,
                'message' => 'Project created successfully',
                'data' => $this->serializeProject($project)
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error creating project: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        $data = json_decode($request->getContent(), true);
        
        try {
            $project = $this->projectManager->update($project, $data);
            
            return $this->json([
                'success' => true,
                'message' => 'Project updated successfully',
                'data' => $this->serializeProject($project)
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error updating project: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        try {
            $this->projectManager->delete($project);
            
            return $this->json([
                'success' => true,
                'message' => 'Project deleted successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error deleting project: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}/users', name: 'add_user', methods: ['POST'])]
    public function addUser(int $id, Request $request): JsonResponse
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['userId'])) {
            return $this->json([
                'success' => false,
                'message' => 'Missing required field: userId'
            ], 400);
        }
        
        $user = $this->userManager->find($data['userId']);
        
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        try {
            $this->projectManager->addUser($project, $user);
            
            return $this->json([
                'success' => true,
                'message' => 'User added to project successfully',
                'data' => [
                    'projectId' => $project->getId(),
                    'userId' => $user->getId()
                ]
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error adding user to project: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}/users/{userId}', name: 'remove_user', methods: ['DELETE'])]
    public function removeUser(int $id, int $userId): JsonResponse
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        $user = $this->userManager->find($userId);
        
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        try {
            $this->projectManager->removeUser($project, $user);
            
            return $this->json([
                'success' => true,
                'message' => 'User removed from project successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error removing user from project: ' . $e->getMessage()
            ], 500);
        }
    }

    private function serializeProject(\App\Entity\Project $project): array
    {
        $users = [];
        foreach ($project->getUsers() as $user) {
            $users[] = [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'email' => $user->getEmail(),
            ];
        }

        $tasks = [];
        foreach ($project->getTasks() as $task) {
            $tasks[] = [
                'id' => $task->getId(),
                'title' => $task->getTitle(),
                'status' => $task->getStatus(),
            ];
        }

        return [
            'id' => $project->getId(),
            'name' => $project->getName(),
            'description' => $project->getDescription(),
            'startDate' => $project->getStartDate()?->format(\DateTime::ATOM),
            'endDate' => $project->getEndDate()?->format(\DateTime::ATOM),
            'users' => $users,
            'tasks' => $tasks,
        ];
    }
}


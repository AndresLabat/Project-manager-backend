<?php

namespace App\Controller;

use App\Manager\TaskManager;
use App\Manager\ProjectManager;
use App\Manager\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/tasks', name: 'api_tasks_')]
class TaskController extends AbstractController
{
    public function __construct(
        private TaskManager $taskManager,
        private ProjectManager $projectManager,
        private UserManager $userManager
    ) {
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $tasks = $this->taskManager->findAll();
        
        return $this->json([
            'success' => true,
            'data' => array_map([$this, 'serializeTask'], $tasks)
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        return $this->json([
            'success' => true,
            'data' => $this->serializeTask($task)
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['title']) || !isset($data['projectId'])) {
            return $this->json([
                'success' => false,
                'message' => 'Missing required fields: title, projectId'
            ], 400);
        }
        
        $project = $this->projectManager->find($data['projectId']);
        if (!$project) {
            return $this->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }
        
        $data['project'] = $project;
        unset($data['projectId']);
        
        if (isset($data['userId'])) {
            $user = $this->userManager->find($data['userId']);
            if (!$user) {
                return $this->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }
            $data['assignedUser'] = $user;
            unset($data['userId']);
        }
        
        try {
            $task = $this->taskManager->create($data);
            
            return $this->json([
                'success' => true,
                'message' => 'Task created successfully',
                'data' => $this->serializeTask($task)
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error creating task: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['projectId'])) {
            $project = $this->projectManager->find($data['projectId']);
            if (!$project) {
                return $this->json([
                    'success' => false,
                    'message' => 'Project not found'
                ], 404);
            }
            $data['project'] = $project;
            unset($data['projectId']);
        }
        
        if (isset($data['userId'])) {
            $user = $this->userManager->find($data['userId']);
            if (!$user) {
                return $this->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }
            $data['assignedUser'] = $user;
            unset($data['userId']);
        }
        
        try {
            $task = $this->taskManager->update($task, $data);
            
            return $this->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'data' => $this->serializeTask($task)
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error updating task: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        try {
            $this->taskManager->delete($task);
            
            return $this->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error deleting task: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}/assign', name: 'assign_user', methods: ['POST'])]
    public function assignUser(int $id, Request $request): JsonResponse
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->json([
                'success' => false,
                'message' => 'Task not found'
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
            $this->taskManager->assignUser($task, $user);
            
            return $this->json([
                'success' => true,
                'message' => 'User assigned to task successfully',
                'data' => [
                    'taskId' => $task->getId(),
                    'userId' => $user->getId()
                ]
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error assigning user to task: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}/unassign', name: 'unassign_user', methods: ['POST'])]
    public function unassignUser(int $id): JsonResponse
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        try {
            $this->taskManager->unassignUser($task);
            
            return $this->json([
                'success' => true,
                'message' => 'User unassigned from task successfully',
                'data' => $this->serializeTask($task)
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error unassigning user from task: ' . $e->getMessage()
            ], 500);
        }
    }

    private function serializeTask(\App\Entity\Task $task): array
    {
        return [
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'description' => $task->getDescription(),
            'status' => $task->getStatus(),
            'createdAt' => $task->getCreatedAt()?->format(DATE_ATOM),
            'dueDate' => $task->getDueDate()?->format(DATE_ATOM),
            'projectId' => $task->getProject()?->getId(),
            'assignedUserId' => $task->getAssignedUser()?->getId(),
        ];
    }
}


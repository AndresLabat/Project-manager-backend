<?php

namespace App\Controller;

use App\Manager\TaskManager;
use App\Manager\ProjectManager;
use App\Manager\UserManager;
use App\Service\ValidationService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/tasks', name: 'api_tasks_')]
class TaskController extends ApiController
{
    public function __construct(
        SerializerInterface $serializer,
        private TaskManager $taskManager,
        private ProjectManager $projectManager,
        private UserManager $userManager,
        private ValidationService $validationService
    ) {
        parent::__construct($serializer);
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request)
    {
        $status = $request->query->get('status');
        $projectId = $request->query->get('projectId');
        $userId = $request->query->get('userId');
        
        $projectId = $projectId !== null ? (int) $projectId : null;
        $userId = $userId !== null ? (int) $userId : null;
        
        // If any filter is provided, use filtered search
        if ($status !== null || $projectId !== null || $userId !== null) {
            $tasks = $this->taskManager->findByFilters($status, $projectId, $userId);
        } else {
            $tasks = $this->taskManager->findAll();
        }
        
        return $this->respondWithSuccess('Tasks retrieved successfully', $tasks, [], true);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id)
    {
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->respondNotFound('Task not found');
        }
        
        return $this->respondWithSuccess('Task retrieved successfully', $task, [], true);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['title']) || !isset($data['projectId'])) {
            return $this->setStatusCode(400)->respondWithErrors('Missing required fields: title, projectId');
        }
        
        if ($error = $this->validationService->validateTitle($data['title'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        if (isset($data['description'])) {
            if ($error = $this->validationService->validateDescription($data['description'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['status'])) {
            if ($error = $this->validationService->validateTaskStatus($data['status'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['dueDate'])) {
            if ($error = $this->validationService->validateDate($data['dueDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        $project = $this->projectManager->find($data['projectId']);
        if (!$project) {
            return $this->respondNotFound('Project not found');
        }
        
        $data['project'] = $project;
        unset($data['projectId']);
        
        if (isset($data['userId'])) {
            $user = $this->userManager->find($data['userId']);
            if (!$user) {
                return $this->respondNotFound('User not found');
            }
            $data['assignedUser'] = $user;
            unset($data['userId']);
        }
        
        try {
            $task = $this->taskManager->create($data);
            
            return $this->respondCreated($task, 'Task created successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error creating task: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->respondNotFound('Task not found');
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['title'])) {
            if ($error = $this->validationService->validateTitle($data['title'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['description'])) {
            if ($error = $this->validationService->validateDescription($data['description'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['status'])) {
            if ($error = $this->validationService->validateTaskStatus($data['status'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['dueDate'])) {
            if ($error = $this->validationService->validateDate($data['dueDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['projectId'])) {
            $project = $this->projectManager->find($data['projectId']);
            if (!$project) {
                return $this->respondNotFound('Project not found');
            }
            $data['project'] = $project;
            unset($data['projectId']);
        }
        
        if (isset($data['userId'])) {
            $user = $this->userManager->find($data['userId']);
            if (!$user) {
                return $this->respondNotFound('User not found');
            }
            $data['assignedUser'] = $user;
            unset($data['userId']);
        }
        
        try {
            $task = $this->taskManager->update($task, $data);
            
            return $this->respondWithSuccess('Task updated successfully', $task);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error updating task: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->respondNotFound('Task not found');
        }
        
        try {
            $this->taskManager->delete($task);
            
            return $this->respondWithSuccess('Task deleted successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error deleting task: ' . $e->getMessage());
        }
    }

    #[Route('/{id}/assign', name: 'assign_user', methods: ['POST'])]
    public function assignUser(int $id, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->respondNotFound('Task not found');
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['userId'])) {
            return $this->setStatusCode(400)->respondWithErrors('Missing required field: userId');
        }
        
        $user = $this->userManager->find($data['userId']);
        
        if (!$user) {
            return $this->respondNotFound('User not found');
        }
        
        try {
            $this->taskManager->assignUser($task, $user);
            
            return $this->respondWithSuccess('User assigned to task successfully', [
                'taskId' => $task->getId(),
                'userId' => $user->getId()
            ]);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error assigning user to task: ' . $e->getMessage());
        }
    }

    #[Route('/{id}/unassign', name: 'unassign_user', methods: ['POST'])]
    public function unassignUser(int $id)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $task = $this->taskManager->find($id);
        
        if (!$task) {
            return $this->respondNotFound('Task not found');
        }
        
        try {
            $this->taskManager->unassignUser($task);
            
            return $this->respondWithSuccess('User unassigned from task successfully', $task, [], true);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error unassigning user from task: ' . $e->getMessage());
        }
    }
}

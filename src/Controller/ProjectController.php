<?php

namespace App\Controller;

use App\Manager\ProjectManager;
use App\Manager\UserManager;
use App\Service\ValidationService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/projects', name: 'api_projects_')]
class ProjectController extends ApiController
{
    public function __construct(
        SerializerInterface $serializer,
        private ProjectManager $projectManager,
        private UserManager $userManager,
        private ValidationService $validationService
    ) {
        parent::__construct($serializer);
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index()
    {
        $projects = $this->projectManager->findAll();
        
        return $this->respondWithSuccess('Projects retrieved successfully', $projects, [], true);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id)
    {
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->respondNotFound('Project not found');
        }
        
        return $this->respondWithSuccess('Project retrieved successfully', $project, [], true);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['name'])) {
            return $this->setStatusCode(400)->respondWithErrors('Missing required field: name');
        }
        
        if ($error = $this->validationService->validateName($data['name'])) {
            return $this->setStatusCode(400)->respondWithErrors($error);
        }
        
        if (isset($data['description'])) {
            if ($error = $this->validationService->validateDescription($data['description'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['startDate'])) {
            if ($error = $this->validationService->validateDate($data['startDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['endDate'])) {
            if ($error = $this->validationService->validateDate($data['endDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        try {
            $project = $this->projectManager->create($data);
            
            return $this->respondCreated($project, 'Project created successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error creating project: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->respondNotFound('Project not found');
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['name'])) {
            if ($error = $this->validationService->validateName($data['name'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['description'])) {
            if ($error = $this->validationService->validateDescription($data['description'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['startDate'])) {
            if ($error = $this->validationService->validateDate($data['startDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        if (isset($data['endDate'])) {
            if ($error = $this->validationService->validateDate($data['endDate'])) {
                return $this->setStatusCode(400)->respondWithErrors($error);
            }
        }
        
        try {
            $project = $this->projectManager->update($project, $data);
            
            return $this->respondWithSuccess('Project updated successfully', $project);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error updating project: ' . $e->getMessage());
        }
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->respondNotFound('Project not found');
        }
        
        try {
            $this->projectManager->delete($project);
            
            return $this->respondWithSuccess('Project deleted successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error deleting project: ' . $e->getMessage());
        }
    }

    #[Route('/{id}/users', name: 'add_user', methods: ['POST'])]
    public function addUser(int $id, Request $request)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->respondNotFound('Project not found');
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
            $this->projectManager->addUser($project, $user);
            
            return $this->respondWithSuccess('User added to project successfully', [
                'projectId' => $project->getId(),
                'userId' => $user->getId()
            ]);
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error adding user to project: ' . $e->getMessage());
        }
    }

    #[Route('/{id}/users/{userId}', name: 'remove_user', methods: ['DELETE'])]
    public function removeUser(int $id, int $userId)
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $project = $this->projectManager->find($id);
        
        if (!$project) {
            return $this->respondNotFound('Project not found');
        }
        
        $user = $this->userManager->find($userId);
        
        if (!$user) {
            return $this->respondNotFound('User not found');
        }
        
        try {
            $this->projectManager->removeUser($project, $user);
            
            return $this->respondWithSuccess('User removed from project successfully');
        } catch (\Exception $e) {
            return $this->setStatusCode(500)->respondWithErrors('Error removing user from project: ' . $e->getMessage());
        }
    }
}


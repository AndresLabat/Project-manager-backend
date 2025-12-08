<?php

namespace App\Manager;

use App\Entity\Task;
use App\Entity\Project;
use App\Entity\User;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;

class TaskManager
{
    public function __construct(
        private TaskRepository $taskRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function findAll(): array
    {
        return $this->taskRepository->findAll();
    }

    public function findByFilters(?string $status = null, ?int $projectId = null, ?int $userId = null): array
    {
        return $this->taskRepository->findByFilters($status, $projectId, $userId);
    }

    public function find(int $id): ?Task
    {
        return $this->taskRepository->find($id);
    }

    public function create(array $data): Task
    {
        $task = new Task();
        $task->setTitle($data['title']);
        
        if (isset($data['description'])) {
            $task->setDescription($data['description']);
        }
        
        $task->setStatus($data['status'] ?? 'Pendiente');
        
        if (isset($data['createdAt'])) {
            $task->setCreatedAt($this->toDateTime($data['createdAt']));
        } else {
            $task->setCreatedAt(new \DateTime());
        }
        
        if (isset($data['dueDate'])) {
            $task->setDueDate($this->toDateTime($data['dueDate']));
        }
        
        if (isset($data['project'])) {
            $task->setProject($data['project']);
        }
        
        if (isset($data['assignedUser'])) {
            $task->setAssignedUser($data['assignedUser']);
        }

        $this->entityManager->persist($task);
        $this->entityManager->flush();

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        if (isset($data['title'])) {
            $task->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $task->setDescription($data['description']);
        }
        if (isset($data['status'])) {
            $task->setStatus($data['status']);
        }
        if (isset($data['dueDate'])) {
            $task->setDueDate($this->toDateTime($data['dueDate']));
        }
        if (isset($data['project'])) {
            $task->setProject($data['project']);
        }
        if (isset($data['assignedUser'])) {
            $task->setAssignedUser($data['assignedUser']);
        }

        $this->entityManager->flush();

        return $task;
    }

    public function delete(Task $task): void
    {
        $this->entityManager->remove($task);
        $this->entityManager->flush();
    }

    public function assignUser(Task $task, User $user): void
    {
        $task->setAssignedUser($user);
        $this->entityManager->flush();
    }

    public function unassignUser(Task $task): void
    {
        $task->setAssignedUser(null);
        $this->entityManager->flush();
    }

    private function toDateTime(mixed $value): ?\DateTime
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTime) {
            return $value;
        }

        try {
            return new \DateTime((string) $value);
        } catch (\Exception $e) {
            throw $e;
        }
    }
}


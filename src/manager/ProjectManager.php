<?php

namespace App\Manager;

use App\Entity\Project;
use App\Entity\User;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProjectManager
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function findAll(): array
    {
        return $this->projectRepository->findAll();
    }

    public function find(int $id): ?Project
    {
        return $this->projectRepository->find($id);
    }

    public function create(array $data): Project
    {
        $project = new Project();
        $project->setName($data['name']);
        
        if (isset($data['description'])) {
            $project->setDescription($data['description']);
        }
        if (isset($data['startDate'])) {
            $project->setStartDate($this->toDateTime($data['startDate']));
        }
        if (isset($data['endDate'])) {
            $project->setEndDate($this->toDateTime($data['endDate']));
        }

        $this->entityManager->persist($project);
        $this->entityManager->flush();

        return $project;
    }

    public function update(Project $project, array $data): Project
    {
        if (isset($data['name'])) {
            $project->setName($data['name']);
        }
        if (isset($data['description'])) {
            $project->setDescription($data['description']);
        }
        if (isset($data['startDate'])) {
            $project->setStartDate($this->toDateTime($data['startDate']));
        }
        if (isset($data['endDate'])) {
            $project->setEndDate($this->toDateTime($data['endDate']));
        }

        $this->entityManager->flush();

        return $project;
    }

    public function delete(Project $project): void
    {
        $this->entityManager->remove($project);
        $this->entityManager->flush();
    }

    public function addUser(Project $project, User $user): void
    {
        $project->addUser($user);
        $this->entityManager->flush();
    }

    public function removeUser(Project $project, User $user): void
    {
        $project->removeUser($user);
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


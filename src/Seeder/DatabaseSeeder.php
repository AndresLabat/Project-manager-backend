<?php

namespace App\Seeder;

use App\Entity\Project;
use App\Entity\Task;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class DatabaseSeeder
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function seed(): void
    {
        // Create admin user
        $admin = new User();
        $admin->setName('Admin User');
        $admin->setEmail('admin@test.com');
        $admin->setRole('admin');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin1234'));
        $this->entityManager->persist($admin);

        // Create regular users
        $user1 = new User();
        $user1->setName('John Doe');
        $user1->setEmail('john@test.com');
        $user1->setRole('user');
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'User1234'));
        $this->entityManager->persist($user1);

        $user2 = new User();
        $user2->setName('Jane Smith');
        $user2->setEmail('jane@test.com');
        $user2->setRole('user');
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'User1234'));
        $this->entityManager->persist($user2);

        $this->entityManager->flush();

        // Create project
        $project = new Project();
        $project->setName('Test Project');
        $project->setDescription('A test project for development');
        $project->setStartDate(new \DateTime('2024-01-01'));
        $project->setEndDate(new \DateTime('2024-12-31'));
        $project->addUser($admin);
        $project->addUser($user1);
        $this->entityManager->persist($project);

        $this->entityManager->flush();

        // Create tasks
        $task1 = new Task();
        $task1->setTitle('Test Task 1');
        $task1->setDescription('First test task');
        $task1->setStatus('pending');
        $task1->setProject($project);
        $task1->setAssignedUser($user1);
        $task1->setCreatedAt(new \DateTime());
        $task1->setDueDate(new \DateTime('+7 days'));
        $this->entityManager->persist($task1);

        $task2 = new Task();
        $task2->setTitle('Test Task 2');
        $task2->setDescription('Second test task');
        $task2->setStatus('in_progress');
        $task2->setProject($project);
        $task2->setAssignedUser($user2);
        $task2->setCreatedAt(new \DateTime());
        $task2->setDueDate(new \DateTime('+10 days'));
        $this->entityManager->persist($task2);

        $this->entityManager->flush();
    }
}


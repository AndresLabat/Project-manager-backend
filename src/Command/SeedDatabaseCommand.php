<?php

namespace App\Command;

use App\Seeder\DatabaseSeeder;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-database',
    description: 'Seed the database with test data',
)]
class SeedDatabaseCommand extends Command
{
    public function __construct(
        private DatabaseSeeder $seeder
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Seeding database...');

        $this->seeder->seed();

        $io->success('Database seeded successfully!');
        $io->text('Admin: admin@test.com / Admin1234');
        $io->text('Users: john@test.com, jane@test.com / User1234');

        return Command::SUCCESS;
    }
}


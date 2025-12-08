<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251208135755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add password field to user table and make email unique';
    }

    public function up(Schema $schema): void
    {
        // Add password column (required for authentication)
        $this->addSql('ALTER TABLE user ADD password VARCHAR(255) NOT NULL');
        
        // Create unique index on email
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON user (email)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_8D93D649E7927C74 ON user');
        $this->addSql('ALTER TABLE user DROP password');
    }
}

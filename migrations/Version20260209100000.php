<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add max_places to events (number of places, null = unlimited). Set by event manager.
 */
final class Version20260209100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add max_places column to events table';
    }

    public function up(Schema $schema): void
    {
        $table = $schema->getTable('events');
        if (!$table->hasColumn('max_places')) {
            $this->addSql('ALTER TABLE events ADD COLUMN max_places INTEGER DEFAULT NULL');
        }
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE events DROP COLUMN max_places');
    }
}

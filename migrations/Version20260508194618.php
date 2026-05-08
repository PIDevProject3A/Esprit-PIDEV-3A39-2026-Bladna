<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260508194618 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Normalize waste_collection enum values from UPPERCASE to lowercase to match PHP enum backing values';
    }

    public function up(Schema $schema): void
    {
        // Normalize status column in waste_collection
        $this->addSql("UPDATE waste_collection SET status = 'pending'    WHERE status = 'PENDING'");
        $this->addSql("UPDATE waste_collection SET status = 'in_progress' WHERE status = 'IN_PROGRESS'");
        $this->addSql("UPDATE waste_collection SET status = 'completed'  WHERE status = 'COMPLETED'");
        $this->addSql("UPDATE waste_collection SET status = 'cancelled'  WHERE status = 'CANCELLED'");

        // Normalize waste_type column in waste_collection (if stored as uppercase)
        $this->addSql("UPDATE waste_collection SET waste_type = LOWER(waste_type) WHERE waste_type != LOWER(waste_type)");

        // Normalize unit column in waste_collection (if stored as uppercase)
        $this->addSql("UPDATE waste_collection SET unit = LOWER(unit) WHERE unit != LOWER(unit)");

        // Normalize type_collection and unit in prevue_collection (if applicable)
        $this->addSql("UPDATE prevue_collection SET type_collection = LOWER(type_collection) WHERE type_collection != LOWER(type_collection)");
        $this->addSql("UPDATE prevue_collection SET unit = LOWER(unit) WHERE unit != LOWER(unit)");
    }

    public function down(Schema $schema): void
    {
        // Revert: uppercase the status column back
        $this->addSql("UPDATE waste_collection SET status = 'PENDING'     WHERE status = 'pending'");
        $this->addSql("UPDATE waste_collection SET status = 'IN_PROGRESS' WHERE status = 'in_progress'");
        $this->addSql("UPDATE waste_collection SET status = 'COMPLETED'   WHERE status = 'completed'");
        $this->addSql("UPDATE waste_collection SET status = 'CANCELLED'   WHERE status = 'cancelled'");
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260302051351 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected NUMERIC(10, 2) DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected DOUBLE PRECISION DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
    }
}

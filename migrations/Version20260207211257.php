<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260207211257 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__events AS SELECT id, name, description, event_date, location, organizer_id, budget, status, photos FROM events');
        $this->addSql('DROP TABLE events');
        $this->addSql('CREATE TABLE events (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description CLOB DEFAULT NULL, event_date DATETIME NOT NULL, location VARCHAR(255) NOT NULL, organizer_id INTEGER DEFAULT NULL, budget NUMERIC(10, 2) DEFAULT NULL, status VARCHAR(255) NOT NULL, photos CLOB DEFAULT NULL, CONSTRAINT fk_events_organizer FOREIGN KEY (organizer_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO events (id, name, description, event_date, location, organizer_id, budget, status, photos) SELECT id, name, description, event_date, location, organizer_id, budget, status, photos FROM __temp__events');
        $this->addSql('DROP TABLE __temp__events');
        $this->addSql('CREATE INDEX IDX_5387574A876C4DDA ON events (organizer_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__events AS SELECT id, name, description, event_date, location, budget, status, photos, organizer_id FROM events');
        $this->addSql('DROP TABLE events');
        $this->addSql('CREATE TABLE events (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description CLOB DEFAULT NULL, event_date DATETIME NOT NULL, location VARCHAR(255) NOT NULL, budget NUMERIC(10, 2) DEFAULT NULL, status VARCHAR(255) NOT NULL, photos CLOB DEFAULT NULL, organizer_id INTEGER NOT NULL, CONSTRAINT FK_5387574A876C4DDA FOREIGN KEY (organizer_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO events (id, name, description, event_date, location, budget, status, photos, organizer_id) SELECT id, name, description, event_date, location, budget, status, photos, organizer_id FROM __temp__events');
        $this->addSql('DROP TABLE __temp__events');
        $this->addSql('CREATE INDEX IDX_5387574A876C4DDA ON events (organizer_id)');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Align waste_collection table with entity: location_name, nullable user_id, description, created_at, updated_at, unit.
 */
final class Version20260204000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'waste_collection: add description, created_at, updated_at, unit; rename user_id to collector_id and make nullable';
    }

    public function up(Schema $schema): void
    {
        $conn = $this->connection;
        $platform = $conn->getDatabasePlatform();

        if ($platform instanceof \Doctrine\DBAL\Platforms\SQLitePlatform) {
            $this->addSql('CREATE TABLE waste_collection_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                collector_id INTEGER DEFAULT NULL,
                location_name VARCHAR(255) NOT NULL,
                waste_type VARCHAR(50) NOT NULL,
                quantity DOUBLE PRECISION NOT NULL,
                collection_date DATETIME NOT NULL,
                gps_location VARCHAR(255) DEFAULT NULL,
                status VARCHAR(50) NOT NULL,
                description TEXT DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME DEFAULT NULL,
                unit VARCHAR(10) DEFAULT \'kg\',
                CONSTRAINT fk_waste_collection_user_new FOREIGN KEY (collector_id) REFERENCES users (id)
            )');
            $this->addSql('INSERT INTO waste_collection_new (id, collector_id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit)
                SELECT id, user_id, location_name, waste_type, quantity, collection_date, gps_location, status, NULL, COALESCE(collection_date, datetime(\'now\')), NULL, \'kg\' FROM waste_collection');
            $this->addSql('DROP TABLE waste_collection');
            $this->addSql('ALTER TABLE waste_collection_new RENAME TO waste_collection');
            $this->addSql('CREATE INDEX idx_waste_collection_user ON waste_collection (collector_id)');
        } else {
            $this->addSql('ALTER TABLE waste_collection ADD description TEXT DEFAULT NULL');
            $this->addSql('ALTER TABLE waste_collection ADD created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
            $this->addSql('ALTER TABLE waste_collection ADD updated_at DATETIME DEFAULT NULL');
            $this->addSql('ALTER TABLE waste_collection ADD unit VARCHAR(10) DEFAULT \'kg\'');
            $this->addSql('ALTER TABLE waste_collection CHANGE user_id collector_id INT DEFAULT NULL');
        }
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('Down migration not implemented for waste_collection schema change.');
    }
}

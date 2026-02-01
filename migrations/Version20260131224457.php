<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260131224457 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__admin_accounts AS SELECT id, first_name, last_name, email, admin_type, created_at FROM admin_accounts');
        $this->addSql('DROP TABLE admin_accounts');
        $this->addSql('CREATE TABLE admin_accounts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, admin_type VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO admin_accounts (id, first_name, last_name, email, admin_type, created_at, password) SELECT id, first_name, last_name, email, admin_type, created_at, \'$2y$13$TempPasswordHash123456789012345678901234567890\' FROM __temp__admin_accounts');
        $this->addSql('DROP TABLE __temp__admin_accounts');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5E6899AAE7927C74 ON admin_accounts (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__admin_accounts AS SELECT id, first_name, last_name, email, admin_type, created_at FROM admin_accounts');
        $this->addSql('DROP TABLE admin_accounts');
        $this->addSql('CREATE TABLE admin_accounts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, admin_type VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO admin_accounts (id, first_name, last_name, email, admin_type, created_at) SELECT id, first_name, last_name, email, admin_type, created_at FROM __temp__admin_accounts');
        $this->addSql('DROP TABLE __temp__admin_accounts');
    }
}

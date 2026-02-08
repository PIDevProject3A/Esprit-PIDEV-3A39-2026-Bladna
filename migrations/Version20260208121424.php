<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260208121424 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__donations AS SELECT id, user_id, amount, donation_type, donation_date, transaction_status FROM donations');
        $this->addSql('DROP TABLE donations');
        $this->addSql('CREATE TABLE donations (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, amount NUMERIC(10, 2) DEFAULT NULL, donation_type VARCHAR(255) NOT NULL, donation_date DATETIME NOT NULL, transaction_status VARCHAR(255) NOT NULL, items CLOB DEFAULT NULL, delivery_method VARCHAR(50) DEFAULT NULL, CONSTRAINT fk_donations_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO donations (id, user_id, amount, donation_type, donation_date, transaction_status) SELECT id, user_id, amount, donation_type, donation_date, transaction_status FROM __temp__donations');
        $this->addSql('DROP TABLE __temp__donations');
        $this->addSql('CREATE INDEX IDX_CDE98962A76ED395 ON donations (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__donations AS SELECT id, amount, donation_type, donation_date, transaction_status, user_id FROM donations');
        $this->addSql('DROP TABLE donations');
        $this->addSql('CREATE TABLE donations (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, amount NUMERIC(10, 2) NOT NULL, donation_type VARCHAR(255) NOT NULL, donation_date DATETIME NOT NULL, transaction_status VARCHAR(255) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_CDE98962A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO donations (id, amount, donation_type, donation_date, transaction_status, user_id) SELECT id, amount, donation_type, donation_date, transaction_status, user_id FROM __temp__donations');
        $this->addSql('DROP TABLE __temp__donations');
        $this->addSql('CREATE INDEX IDX_CDE98962A76ED395 ON donations (user_id)');
    }
}

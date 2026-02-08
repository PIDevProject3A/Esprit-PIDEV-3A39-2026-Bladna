<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add cardholder and billing address fields to registrations (for Credit Card).
 */
final class Version20260208170000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add cardholderName, billing country/line1/line2/postalCode/city to registrations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE registrations ADD COLUMN cardholder_name VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN billing_country VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN billing_line1 VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN billing_line2 VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN billing_postal_code VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN billing_city VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE TEMPORARY TABLE __temp__registrations AS SELECT id, registration_date, amount, payment_method, user_id, event_id FROM registrations');
        $this->addSql('DROP TABLE registrations');
        $this->addSql('CREATE TABLE registrations (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, registration_date DATETIME NOT NULL, amount NUMERIC(10, 2) NOT NULL, payment_method VARCHAR(255) NOT NULL, user_id INTEGER NOT NULL, event_id INTEGER NOT NULL, CONSTRAINT FK_53DE51E7A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_53DE51E771F7E88B FOREIGN KEY (event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO registrations (id, registration_date, amount, payment_method, user_id, event_id) SELECT id, registration_date, amount, payment_method, user_id, event_id FROM __temp__registrations');
        $this->addSql('DROP TABLE __temp__registrations');
        $this->addSql('CREATE INDEX IDX_53DE51E7A76ED395 ON registrations (user_id)');
        $this->addSql('CREATE INDEX IDX_53DE51E771F7E88B ON registrations (event_id)');
    }
}

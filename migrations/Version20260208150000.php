<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Remove Stripe columns from registrations: stripe_session_id, payment_status.
 */
final class Version20260208150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Drop stripe_session_id and payment_status from registrations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TEMPORARY TABLE __temp__registrations AS SELECT id, registration_date, amount, payment_method, user_id, event_id FROM registrations');
        $this->addSql('DROP TABLE registrations');
        $this->addSql('CREATE TABLE registrations (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, registration_date DATETIME NOT NULL, amount NUMERIC(10, 2) NOT NULL, payment_method VARCHAR(255) NOT NULL, user_id INTEGER NOT NULL, event_id INTEGER NOT NULL, CONSTRAINT FK_53DE51E7A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_53DE51E771F7E88B FOREIGN KEY (event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO registrations (id, registration_date, amount, payment_method, user_id, event_id) SELECT id, registration_date, amount, payment_method, user_id, event_id FROM __temp__registrations');
        $this->addSql('DROP TABLE __temp__registrations');
        $this->addSql('CREATE INDEX IDX_53DE51E7A76ED395 ON registrations (user_id)');
        $this->addSql('CREATE INDEX IDX_53DE51E771F7E88B ON registrations (event_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE registrations ADD COLUMN stripe_session_id VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE registrations ADD COLUMN payment_status VARCHAR(255) DEFAULT NULL');
    }
}

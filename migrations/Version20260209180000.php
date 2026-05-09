<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add registration_blocked to users and fraud_alerts table.
 */
final class Version20260209180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add registration_blocked to users and fraud_alerts table for fraud blocking';
    }

    public function up(Schema $schema): void
    {
        $usersTable = $schema->getTable('users');
        if (!$usersTable->hasColumn('registration_blocked')) {
            $this->addSql('ALTER TABLE users ADD COLUMN registration_blocked INTEGER DEFAULT 0 NOT NULL');
        }
        if (!$schema->hasTable('fraud_alerts')) {
            $this->addSql('CREATE TABLE fraud_alerts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, reason CLOB NOT NULL, blocked_at DATETIME NOT NULL, resolved_at DATETIME DEFAULT NULL, CONSTRAINT FK_fraud_alerts_user FOREIGN KEY (user_id) REFERENCES users (id))');
            $this->addSql('CREATE INDEX IDX_fraud_alerts_user ON fraud_alerts (user_id)');
        }
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE fraud_alerts');
        $this->addSql('ALTER TABLE users DROP COLUMN registration_blocked');
    }
}

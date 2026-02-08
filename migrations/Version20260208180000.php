<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Replace legacy 'PayPal' payment_method by 'Cash' (PayPal removed from enum).
 */
final class Version20260208180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return "Update payment_method: set 'Cash' where it was 'PayPal' in registrations and payment_system";
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE registrations SET payment_method = 'Cash' WHERE payment_method = 'PayPal'");
        $this->addSql("UPDATE payment_system SET payment_method = 'Cash' WHERE payment_method = 'PayPal'");
    }

    public function down(Schema $schema): void
    {
        // No revert: PayPal case is removed from enum.
    }
}

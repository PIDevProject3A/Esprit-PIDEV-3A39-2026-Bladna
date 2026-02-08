<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Fix data: replace legacy 'Stripe' payment_method by 'Credit Card' in registrations.
 */
final class Version20260208160000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return "Update registrations: set payment_method to 'Credit Card' where it was 'Stripe'";
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE registrations SET payment_method = 'Credit Card' WHERE payment_method = 'Stripe'");
    }

    public function down(Schema $schema): void
    {
        // No revert: we do not restore 'Stripe' as it was removed from the enum.
    }
}

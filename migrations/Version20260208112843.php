<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260208112843 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add indexes on forum_responses (status, created_at)';
    }

    public function up(Schema $schema): void
    {
        // Ajouter les index sur forum_responses (sans recréer la table)
        $this->addSql('CREATE INDEX IF NOT EXISTS idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX IF NOT EXISTS idx_forum_response_created_at ON forum_responses (created_at)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX IF EXISTS idx_forum_response_status');
        $this->addSql('DROP INDEX IF EXISTS idx_forum_response_created_at');
    }
}

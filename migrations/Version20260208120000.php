<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Translate forum category names from French to English.
 */
final class Version20260208120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Translate forum category names to English';
    }

    public function up(Schema $schema): void
    {
        $map = [
            'Général' => 'General',
            'Réclamations' => 'Complaints',
            'Événements recyclage' => 'Recycling Events',
            'Idées et suggestions' => 'Ideas and Suggestions',
        ];

        $conn = $this->connection;
        foreach ($map as $french => $english) {
            $conn->executeStatement(
                'UPDATE forum_categories SET name = ? WHERE name = ?',
                [$english, $french]
            );
        }
    }

    public function down(Schema $schema): void
    {
        $map = [
            'General' => 'Général',
            'Complaints' => 'Réclamations',
            'Recycling Events' => 'Événements recyclage',
            'Ideas and Suggestions' => 'Idées et suggestions',
        ];

        $conn = $this->connection;
        foreach ($map as $english => $french) {
            $conn->executeStatement(
                'UPDATE forum_categories SET name = ? WHERE name = ?',
                [$french, $english]
            );
        }
    }
}

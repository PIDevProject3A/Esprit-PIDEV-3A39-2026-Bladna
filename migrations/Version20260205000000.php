<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260205000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename forum_posts table to forum_responses';
    }

    public function up(Schema $schema): void
    {
        // Ne rien faire si forum_posts n'existe pas (table déjà forum_responses)
        $conn = $this->connection;
        $result = $conn->executeQuery("SELECT 1 FROM sqlite_master WHERE type='table' AND name='forum_posts'");
        if ($result->fetchOne() === false) {
            return;
        }

        // SQLite : créer forum_responses, copier les données, supprimer forum_posts
        $this->addSql('CREATE TABLE forum_responses_new (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B_NEW ON forum_responses_new (author_id)');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D_NEW ON forum_responses_new (topic_id)');
        $this->addSql('INSERT INTO forum_responses_new SELECT * FROM forum_posts');
        $this->addSql('DROP TABLE forum_posts');
        $this->addSql('ALTER TABLE forum_responses_new RENAME TO forum_responses');
    }

    public function down(Schema $schema): void
    {
        // Reverse: créer forum_posts, copier les données, supprimer forum_responses
        $this->addSql('CREATE TABLE forum_posts_new (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B_OLD ON forum_posts_new (author_id)');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D_OLD ON forum_posts_new (topic_id)');
        $this->addSql('INSERT INTO forum_posts_new SELECT * FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('ALTER TABLE forum_posts_new RENAME TO forum_posts');
    }
}


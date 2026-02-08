<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260204145641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE forum_categories (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) DEFAULT NULL, description CLOB DEFAULT NULL)');
        $this->addSql('CREATE TABLE forum_posts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B ON forum_posts (author_id)');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D ON forum_posts (topic_id)');
        $this->addSql('CREATE TABLE forum_topics (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, related_event_id INTEGER DEFAULT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_895975E8F675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E8D774A626 FOREIGN KEY (related_event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E812469DE2 FOREIGN KEY (category_id) REFERENCES forum_categories (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_895975E8F675F31B ON forum_topics (author_id)');
        $this->addSql('CREATE INDEX IDX_895975E8D774A626 ON forum_topics (related_event_id)');
        $this->addSql('CREATE INDEX IDX_895975E812469DE2 ON forum_topics (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE forum_categories');
        $this->addSql('DROP TABLE forum_posts');
        $this->addSql('DROP TABLE forum_topics');
    }
}

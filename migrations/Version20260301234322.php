<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260301234322 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_posts AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_posts');
        $this->addSql('DROP TABLE forum_posts');
        $this->addSql('CREATE TABLE forum_posts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_posts (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_posts');
        $this->addSql('DROP TABLE __temp__forum_posts');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D ON forum_posts (topic_id)');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B ON forum_posts (author_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_responses AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('CREATE TABLE forum_responses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_F161BC2F675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F161BC21F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_responses (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_responses');
        $this->addSql('DROP TABLE __temp__forum_responses');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX IDX_F161BC21F55203D ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX IDX_F161BC2F675F31B ON forum_responses (author_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_posts AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_posts');
        $this->addSql('DROP TABLE forum_posts');
        $this->addSql('CREATE TABLE forum_posts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_posts (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_posts');
        $this->addSql('DROP TABLE __temp__forum_posts');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B ON forum_posts (author_id)');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D ON forum_posts (topic_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_responses AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('CREATE TABLE forum_responses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_F161BC2F675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F161BC21F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_responses (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_responses');
        $this->addSql('DROP TABLE __temp__forum_responses');
        $this->addSql('CREATE INDEX IDX_F161BC2F675F31B ON forum_responses (author_id)');
        $this->addSql('CREATE INDEX IDX_F161BC21F55203D ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');
    }
}

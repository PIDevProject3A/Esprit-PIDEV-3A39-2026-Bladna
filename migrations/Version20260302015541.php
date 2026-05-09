<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260302015541 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Doctrine Doctor fixes: TransparencyDashboard totalWasteCollected DECIMAL; ForumTopic/Response/Post cascade+onDelete CASCADE; User/WasteCollection enum length; User password/resetToken Ignore (code-only).';
    }

    public function up(Schema $schema): void
    {
        // Ensure registration_blocked exists on users (may be missing if Version20260209180000 was skipped)
        try {
            $this->connection->executeStatement('ALTER TABLE users ADD COLUMN registration_blocked INTEGER DEFAULT 0 NOT NULL');
        } catch (\Throwable $e) {
            if (strpos($e->getMessage(), 'duplicate column') === false) {
                throw $e;
            }
        }

        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_posts AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_posts');
        $this->addSql('DROP TABLE forum_posts');
        $this->addSql('CREATE TABLE forum_posts (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_90291C2DF675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_90291C2D1F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_posts (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_posts');
        $this->addSql('DROP TABLE __temp__forum_posts');
        $this->addSql('CREATE INDEX IDX_90291C2D1F55203D ON forum_posts (topic_id)');
        $this->addSql('CREATE INDEX IDX_90291C2DF675F31B ON forum_posts (author_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_responses AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('CREATE TABLE forum_responses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_F161BC2F675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F161BC21F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_responses (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_responses');
        $this->addSql('DROP TABLE __temp__forum_responses');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX IDX_F161BC21F55203D ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX IDX_F161BC2F675F31B ON forum_responses (author_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_topics AS SELECT id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id FROM forum_topics');
        $this->addSql('DROP TABLE forum_topics');
        $this->addSql('CREATE TABLE forum_topics (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, related_event_id INTEGER DEFAULT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_895975E8F675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E8D774A626 FOREIGN KEY (related_event_id) REFERENCES events (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E812469DE2 FOREIGN KEY (category_id) REFERENCES forum_categories (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_topics (id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id) SELECT id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id FROM __temp__forum_topics');
        $this->addSql('DROP TABLE __temp__forum_topics');
        $this->addSql('CREATE INDEX IDX_895975E812469DE2 ON forum_topics (category_id)');
        $this->addSql('CREATE INDEX IDX_895975E8D774A626 ON forum_topics (related_event_id)');
        $this->addSql('CREATE INDEX IDX_895975E8F675F31B ON forum_topics (author_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected NUMERIC(12, 2) DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
        $this->addSql('CREATE TEMPORARY TABLE __temp__users AS SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM users');
        $this->addSql('DROP TABLE users');
        $this->addSql('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, user_type VARCHAR(50) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, payment_account VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, reset_token VARCHAR(100) DEFAULT NULL, reset_token_expires_at DATETIME DEFAULT NULL, azure_face_person_id VARCHAR(255) DEFAULT NULL, registration_blocked BOOLEAN DEFAULT 0 NOT NULL)');
        $this->addSql('INSERT INTO users (id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked) SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM __temp__users');
        $this->addSql('DROP TABLE __temp__users');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__waste_collection AS SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id FROM waste_collection');
        $this->addSql('DROP TABLE waste_collection');
        $this->addSql('CREATE TABLE waste_collection (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, location_name VARCHAR(255) NOT NULL, waste_type VARCHAR(50) NOT NULL, quantity DOUBLE PRECISION NOT NULL, collection_date DATETIME NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, status VARCHAR(50) NOT NULL, description CLOB DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, unit VARCHAR(10) DEFAULT NULL, collector_id INTEGER DEFAULT NULL, CONSTRAINT FK_9DD22100670BAFFE FOREIGN KEY (collector_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO waste_collection (id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id) SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id FROM __temp__waste_collection');
        $this->addSql('DROP TABLE __temp__waste_collection');
        $this->addSql('CREATE INDEX IDX_9DD22100670BAFFE ON waste_collection (collector_id)');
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
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_topics AS SELECT id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id FROM forum_topics');
        $this->addSql('DROP TABLE forum_topics');
        $this->addSql('CREATE TABLE forum_topics (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, related_event_id INTEGER DEFAULT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_895975E8F675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E8D774A626 FOREIGN KEY (related_event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_895975E812469DE2 FOREIGN KEY (category_id) REFERENCES forum_categories (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_topics (id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id) SELECT id, title, content, status, created_at, updated_at, author_id, related_event_id, category_id FROM __temp__forum_topics');
        $this->addSql('DROP TABLE __temp__forum_topics');
        $this->addSql('CREATE INDEX IDX_895975E8F675F31B ON forum_topics (author_id)');
        $this->addSql('CREATE INDEX IDX_895975E8D774A626 ON forum_topics (related_event_id)');
        $this->addSql('CREATE INDEX IDX_895975E812469DE2 ON forum_topics (category_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected DOUBLE PRECISION DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
        $this->addSql('CREATE TEMPORARY TABLE __temp__users AS SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM "users"');
        $this->addSql('DROP TABLE "users"');
        $this->addSql('CREATE TABLE "users" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, user_type VARCHAR(255) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, payment_account VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, reset_token VARCHAR(100) DEFAULT NULL, reset_token_expires_at DATETIME DEFAULT NULL, azure_face_person_id VARCHAR(255) DEFAULT NULL, registration_blocked BOOLEAN DEFAULT 0 NOT NULL)');
        $this->addSql('INSERT INTO "users" (id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked) SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM __temp__users');
        $this->addSql('DROP TABLE __temp__users');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON "users" (email)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__waste_collection AS SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id FROM waste_collection');
        $this->addSql('DROP TABLE waste_collection');
        $this->addSql('CREATE TABLE waste_collection (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, location_name VARCHAR(255) NOT NULL, waste_type VARCHAR(255) NOT NULL, quantity DOUBLE PRECISION NOT NULL, collection_date DATETIME NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, status VARCHAR(255) NOT NULL, description CLOB DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, unit VARCHAR(10) DEFAULT NULL, collector_id INTEGER DEFAULT NULL, CONSTRAINT FK_9DD22100670BAFFE FOREIGN KEY (collector_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO waste_collection (id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id) SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, description, created_at, updated_at, unit, collector_id FROM __temp__waste_collection');
        $this->addSql('DROP TABLE __temp__waste_collection');
        $this->addSql('CREATE INDEX IDX_9DD22100670BAFFE ON waste_collection (collector_id)');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260302064751 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_responses AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('CREATE TABLE forum_responses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_F161BC2F675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F161BC21F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_responses (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_responses');
        $this->addSql('DROP TABLE __temp__forum_responses');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX IDX_F161BC21F55203D ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX IDX_F161BC2F675F31B ON forum_responses (author_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected NUMERIC(10, 2) DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
        $this->addSql('CREATE TEMPORARY TABLE __temp__users AS SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM users');
        $this->addSql('DROP TABLE users');
        $this->addSql('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) DEFAULT NULL, user_type VARCHAR(255) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, payment_account VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, reset_token VARCHAR(100) DEFAULT NULL, reset_token_expires_at DATETIME DEFAULT NULL, azure_face_person_id VARCHAR(255) DEFAULT NULL, registration_blocked BOOLEAN DEFAULT 0 NOT NULL, google_id VARCHAR(255) DEFAULT NULL)');
        $this->addSql('INSERT INTO users (id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked) SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at, reset_token, reset_token_expires_at, azure_face_person_id, registration_blocked FROM __temp__users');
        $this->addSql('DROP TABLE __temp__users');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forum_responses AS SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM forum_responses');
        $this->addSql('DROP TABLE forum_responses');
        $this->addSql('CREATE TABLE forum_responses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, author_id INTEGER NOT NULL, topic_id INTEGER NOT NULL, CONSTRAINT FK_F161BC2F675F31B FOREIGN KEY (author_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F161BC21F55203D FOREIGN KEY (topic_id) REFERENCES forum_topics (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forum_responses (id, content, status, created_at, updated_at, author_id, topic_id) SELECT id, content, status, created_at, updated_at, author_id, topic_id FROM __temp__forum_responses');
        $this->addSql('DROP TABLE __temp__forum_responses');
        $this->addSql('CREATE INDEX IDX_F161BC2F675F31B ON forum_responses (author_id)');
        $this->addSql('CREATE INDEX IDX_F161BC21F55203D ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');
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
    }
}

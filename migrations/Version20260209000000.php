<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Consolidated migration: Creates all application tables for SQLite.
 */
final class Version20260209000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Consolidated migration: Creates all application tables including users, forum, events, donations, registrations, and supporting tables';
    }

    public function up(Schema $schema): void
    {
        // =====================================================================
        // USERS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL,
            user_type VARCHAR(255) NOT NULL,
            gps_location VARCHAR(255) DEFAULT NULL,
            profile_picture VARCHAR(255) DEFAULT NULL,
            payment_account VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        )');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');

        // =====================================================================
        // ADMIN ACCOUNTS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE admin_accounts (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL,
            admin_type VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL
        )');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_admin_accounts_email ON admin_accounts (email)');

        // =====================================================================
        // WASTE COLLECTION TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE waste_collection (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            collector_id INTEGER DEFAULT NULL,
            location_name VARCHAR(255) NOT NULL,
            waste_type VARCHAR(255) NOT NULL,
            quantity DOUBLE PRECISION NOT NULL,
            collection_date DATETIME NOT NULL,
            gps_location VARCHAR(255) DEFAULT NULL,
            status VARCHAR(255) NOT NULL,
            description CLOB DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            unit VARCHAR(10) DEFAULT NULL,
            CONSTRAINT FK_9DD22100670BAFFE FOREIGN KEY (collector_id) REFERENCES users (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_9DD22100670BAFFE ON waste_collection (collector_id)');

        // =====================================================================
        // RECYCLING BUYERS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE recycling_buyers (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NOT NULL,
            buyer_type VARCHAR(255) NOT NULL,
            gps_location VARCHAR(255) DEFAULT NULL,
            conditions VARCHAR(255) DEFAULT NULL,
            contact_phone VARCHAR(255) DEFAULT NULL,
            contact_email VARCHAR(255) DEFAULT NULL,
            website VARCHAR(255) DEFAULT NULL,
            CONSTRAINT FK_43DB196FA76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_43DB196FA76ED395 ON recycling_buyers (user_id)');

        // =====================================================================
        // DONATIONS TABLE (with goods and service donation fields)
        // =====================================================================
        $this->addSql('CREATE TABLE donations (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NOT NULL,
            amount NUMERIC(10, 2) DEFAULT NULL,
            donation_type VARCHAR(255) NOT NULL,
            donation_date DATETIME NOT NULL,
            transaction_status VARCHAR(255) NOT NULL,
            goods_type VARCHAR(255) DEFAULT NULL,
            goods_description CLOB DEFAULT NULL,
            goods_quantity INTEGER DEFAULT NULL,
            goods_condition VARCHAR(100) DEFAULT NULL,
            estimated_value NUMERIC(10, 2) DEFAULT NULL,
            service_type VARCHAR(255) DEFAULT NULL,
            service_description CLOB DEFAULT NULL,
            estimated_hours INTEGER DEFAULT NULL,
            skills VARCHAR(255) DEFAULT NULL,
            availability_date DATE DEFAULT NULL,
            CONSTRAINT FK_CDE98962A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_CDE98962A76ED395 ON donations (user_id)');

        // =====================================================================
        // EVENTS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE events (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            name VARCHAR(255) NOT NULL,
            description CLOB DEFAULT NULL,
            event_date DATETIME NOT NULL,
            location VARCHAR(255) NOT NULL,
            organizer_id INTEGER DEFAULT NULL,
            budget NUMERIC(10, 2) DEFAULT NULL,
            status VARCHAR(255) NOT NULL,
            photos CLOB DEFAULT NULL,
            CONSTRAINT FK_5387574A876C4DDA FOREIGN KEY (organizer_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_5387574A876C4DDA ON events (organizer_id)');

        // =====================================================================
        // REGISTRATIONS TABLE (for event registrations with billing info)
        // =====================================================================
        $this->addSql('CREATE TABLE registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            registration_date DATETIME NOT NULL,
            amount NUMERIC(10, 2) NOT NULL,
            payment_method VARCHAR(255) NOT NULL,
            user_id INTEGER NOT NULL,
            event_id INTEGER NOT NULL,
            cardholder_name VARCHAR(255) DEFAULT NULL,
            billing_country VARCHAR(255) DEFAULT NULL,
            billing_line1 VARCHAR(255) DEFAULT NULL,
            billing_line2 VARCHAR(255) DEFAULT NULL,
            billing_postal_code VARCHAR(50) DEFAULT NULL,
            billing_city VARCHAR(255) DEFAULT NULL,
            CONSTRAINT FK_53DE51E7A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_53DE51E771F7E88B FOREIGN KEY (event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_53DE51E7A76ED395 ON registrations (user_id)');
        $this->addSql('CREATE INDEX IDX_53DE51E771F7E88B ON registrations (event_id)');

        // =====================================================================
        // TRANSACTIONS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            amount NUMERIC(10, 2) NOT NULL,
            transaction_type VARCHAR(255) NOT NULL,
            transaction_date DATETIME NOT NULL,
            source_user_id INTEGER NOT NULL,
            target_user_id INTEGER NOT NULL,
            payment_status VARCHAR(255) NOT NULL,
            CONSTRAINT FK_EAA81A4CEEB16BFD FOREIGN KEY (source_user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_EAA81A4C6C066AFE FOREIGN KEY (target_user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_EAA81A4CEEB16BFD ON transactions (source_user_id)');
        $this->addSql('CREATE INDEX IDX_EAA81A4C6C066AFE ON transactions (target_user_id)');

        // =====================================================================
        // GPS MAP TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE gps_map (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NOT NULL,
            gps_location VARCHAR(255) NOT NULL,
            point_type VARCHAR(255) NOT NULL,
            distance DOUBLE PRECISION DEFAULT NULL,
            CONSTRAINT FK_99AF5696A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_99AF5696A76ED395 ON gps_map (user_id)');

        // =====================================================================
        // TRANSPARENCY DASHBOARD TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE transparency_dashboard (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            total_waste_collected DOUBLE PRECISION DEFAULT NULL,
            total_amount_raised NUMERIC(10, 2) DEFAULT NULL,
            total_trees_planted INTEGER DEFAULT NULL,
            events_planned INTEGER DEFAULT NULL,
            budget_allocated NUMERIC(10, 2) DEFAULT NULL,
            budget_used NUMERIC(10, 2) DEFAULT NULL
        )');

        // =====================================================================
        // NOTIFICATIONS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NOT NULL,
            message CLOB NOT NULL,
            notification_type VARCHAR(255) NOT NULL,
            sent_at DATETIME NOT NULL,
            read_status VARCHAR(255) NOT NULL,
            CONSTRAINT FK_6000B0D3A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_6000B0D3A76ED395 ON notifications (user_id)');

        // =====================================================================
        // PAYMENT SYSTEM TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE payment_system (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NOT NULL,
            amount NUMERIC(10, 2) NOT NULL,
            payment_method VARCHAR(255) NOT NULL,
            payment_status VARCHAR(255) NOT NULL,
            transaction_id INTEGER DEFAULT NULL,
            CONSTRAINT FK_EC758A1DA76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_EC758A1D2FC0CB0F FOREIGN KEY (transaction_id) REFERENCES transactions (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_EC758A1DA76ED395 ON payment_system (user_id)');
        $this->addSql('CREATE INDEX IDX_EC758A1D2FC0CB0F ON payment_system (transaction_id)');

        // =====================================================================
        // FORUM CATEGORIES TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE forum_categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) DEFAULT NULL,
            description CLOB DEFAULT NULL
        )');

        // =====================================================================
        // FORUM TOPICS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE forum_topics (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            title VARCHAR(255) NOT NULL,
            content CLOB NOT NULL,
            status VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            author_id INTEGER NOT NULL,
            related_event_id INTEGER DEFAULT NULL,
            category_id INTEGER NOT NULL,
            CONSTRAINT FK_895975E8F675F31B FOREIGN KEY (author_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_895975E8D774A626 FOREIGN KEY (related_event_id) REFERENCES events (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_895975E812469DE2 FOREIGN KEY (category_id) REFERENCES forum_categories (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_895975E8F675F31B ON forum_topics (author_id)');
        $this->addSql('CREATE INDEX IDX_895975E8D774A626 ON forum_topics (related_event_id)');
        $this->addSql('CREATE INDEX IDX_895975E812469DE2 ON forum_topics (category_id)');

        // =====================================================================
        // FORUM RESPONSES TABLE (formerly forum_posts)
        // =====================================================================
        $this->addSql('CREATE TABLE forum_responses (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            content CLOB NOT NULL,
            status VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            author_id INTEGER NOT NULL,
            topic_id INTEGER NOT NULL,
            CONSTRAINT FK_forum_responses_author FOREIGN KEY (author_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
            CONSTRAINT FK_forum_responses_topic FOREIGN KEY (topic_id) REFERENCES forum_topics (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_forum_responses_author ON forum_responses (author_id)');
        $this->addSql('CREATE INDEX IDX_forum_responses_topic ON forum_responses (topic_id)');
        $this->addSql('CREATE INDEX idx_forum_response_status ON forum_responses (status)');
        $this->addSql('CREATE INDEX idx_forum_response_created_at ON forum_responses (created_at)');

        // =====================================================================
        // MESSENGER MESSAGES TABLE (Symfony Messenger)
        // =====================================================================
        $this->addSql('CREATE TABLE messenger_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            body CLOB NOT NULL,
            headers CLOB NOT NULL,
            queue_name VARCHAR(190) NOT NULL,
            created_at DATETIME NOT NULL,
            available_at DATETIME NOT NULL,
            delivered_at DATETIME DEFAULT NULL
        )');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');

        // =====================================================================
        // DOCTRINE MIGRATION VERSIONS TABLE
        // =====================================================================
        $this->addSql('CREATE TABLE IF NOT EXISTS doctrine_migration_versions (
            version VARCHAR(191) NOT NULL PRIMARY KEY,
            executed_at DATETIME DEFAULT NULL,
            execution_time INTEGER DEFAULT NULL
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS forum_responses');
        $this->addSql('DROP TABLE IF EXISTS forum_topics');
        $this->addSql('DROP TABLE IF EXISTS forum_categories');
        $this->addSql('DROP TABLE IF EXISTS registrations');
        $this->addSql('DROP TABLE IF EXISTS payment_system');
        $this->addSql('DROP TABLE IF EXISTS notifications');
        $this->addSql('DROP TABLE IF EXISTS transparency_dashboard');
        $this->addSql('DROP TABLE IF EXISTS gps_map');
        $this->addSql('DROP TABLE IF EXISTS transactions');
        $this->addSql('DROP TABLE IF EXISTS events');
        $this->addSql('DROP TABLE IF EXISTS donations');
        $this->addSql('DROP TABLE IF EXISTS recycling_buyers');
        $this->addSql('DROP TABLE IF EXISTS waste_collection');
        $this->addSql('DROP TABLE IF EXISTS admin_accounts');
        $this->addSql('DROP TABLE IF EXISTS users');
        $this->addSql('DROP TABLE IF EXISTS messenger_messages');
    }
}

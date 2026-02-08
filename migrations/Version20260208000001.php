<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Consolidated migration: Creates all application tables for SQLite
 */
final class Version20260208000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creates all application tables: users, waste_collection, recycling_buyers, donations, events, transactions, gps_map, transparency_dashboard, admin_accounts, notifications, payment_system';
    }

    public function up(Schema $schema): void
    {
        // Users table
        $this->addSql('CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            user_type VARCHAR(50) NOT NULL,
            gps_location VARCHAR(255) DEFAULT NULL,
            profile_picture VARCHAR(255) DEFAULT NULL,
            payment_account VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        )');

        // Waste Collection table (with collector_id, description, created_at, updated_at, unit)
        $this->addSql('CREATE TABLE waste_collection (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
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
            CONSTRAINT FK_9DD22100670BAFFE FOREIGN KEY (collector_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE
        )');
        $this->addSql('CREATE INDEX IDX_9DD22100670BAFFE ON waste_collection (collector_id)');

        // Recycling Buyers table
        $this->addSql('CREATE TABLE recycling_buyers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            buyer_type VARCHAR(50) NOT NULL,
            gps_location VARCHAR(255) DEFAULT NULL,
            conditions VARCHAR(255) DEFAULT NULL,
            contact_phone VARCHAR(255) DEFAULT NULL,
            contact_email VARCHAR(255) DEFAULT NULL,
            website VARCHAR(255) DEFAULT NULL,
            CONSTRAINT fk_recycling_buyers_user FOREIGN KEY (user_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_recycling_buyers_user ON recycling_buyers (user_id)');

        // Donations table
        $this->addSql('CREATE TABLE donations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            donation_type VARCHAR(50) NOT NULL,
            donation_date DATETIME NOT NULL,
            transaction_status VARCHAR(50) NOT NULL,
            CONSTRAINT fk_donations_user FOREIGN KEY (user_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_donations_user ON donations (user_id)');

        // Events table
        $this->addSql('CREATE TABLE events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT DEFAULT NULL,
            event_date DATETIME NOT NULL,
            location VARCHAR(255) NOT NULL,
            organizer_id INTEGER NOT NULL,
            budget DECIMAL(10, 2) DEFAULT NULL,
            status VARCHAR(50) NOT NULL,
            photos TEXT DEFAULT NULL,
            CONSTRAINT fk_events_organizer FOREIGN KEY (organizer_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_events_organizer ON events (organizer_id)');

        // Transactions table
        $this->addSql('CREATE TABLE transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            amount DECIMAL(10, 2) NOT NULL,
            transaction_type VARCHAR(50) NOT NULL,
            transaction_date DATETIME NOT NULL,
            source_user_id INTEGER NOT NULL,
            target_user_id INTEGER NOT NULL,
            payment_status VARCHAR(50) NOT NULL,
            CONSTRAINT fk_transactions_source_user FOREIGN KEY (source_user_id) REFERENCES users (id),
            CONSTRAINT fk_transactions_target_user FOREIGN KEY (target_user_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_transactions_source_user ON transactions (source_user_id)');
        $this->addSql('CREATE INDEX idx_transactions_target_user ON transactions (target_user_id)');

        // GPS Map table
        $this->addSql('CREATE TABLE gps_map (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            gps_location VARCHAR(255) NOT NULL,
            point_type VARCHAR(50) NOT NULL,
            distance DOUBLE PRECISION DEFAULT NULL,
            CONSTRAINT fk_gps_map_user FOREIGN KEY (user_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_gps_map_user ON gps_map (user_id)');

        // Transparency Dashboard table
        $this->addSql('CREATE TABLE transparency_dashboard (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            total_waste_collected DOUBLE PRECISION DEFAULT NULL,
            total_amount_raised DECIMAL(10, 2) DEFAULT NULL,
            total_trees_planted INTEGER DEFAULT NULL,
            events_planned INTEGER DEFAULT NULL,
            budget_allocated DECIMAL(10, 2) DEFAULT NULL,
            budget_used DECIMAL(10, 2) DEFAULT NULL
        )');

        // Admin Accounts table (with password and unique email)
        $this->addSql('CREATE TABLE admin_accounts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            admin_type VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL
        )');

        // Notifications table
        $this->addSql('CREATE TABLE notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            message TEXT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_at DATETIME NOT NULL,
            read_status VARCHAR(50) NOT NULL,
            CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users (id)
        )');
        $this->addSql('CREATE INDEX idx_notifications_user ON notifications (user_id)');

        // Payment System table
        $this->addSql('CREATE TABLE payment_system (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            payment_method VARCHAR(50) NOT NULL,
            payment_status VARCHAR(50) NOT NULL,
            transaction_id INTEGER DEFAULT NULL,
            CONSTRAINT fk_payment_system_user FOREIGN KEY (user_id) REFERENCES users (id),
            CONSTRAINT fk_payment_system_transaction FOREIGN KEY (transaction_id) REFERENCES transactions (id)
        )');
        $this->addSql('CREATE INDEX idx_payment_system_user ON payment_system (user_id)');
        $this->addSql('CREATE INDEX idx_payment_system_transaction ON payment_system (transaction_id)');

        // Messenger messages table (required by Symfony Messenger)
        $this->addSql('CREATE TABLE messenger_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            body TEXT NOT NULL,
            headers TEXT NOT NULL,
            queue_name VARCHAR(190) NOT NULL,
            created_at DATETIME NOT NULL,
            available_at DATETIME NOT NULL,
            delivered_at DATETIME DEFAULT NULL
        )');
        $this->addSql('CREATE INDEX idx_messenger_messages_queue_name ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX idx_messenger_messages_available_at ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX idx_messenger_messages_delivered_at ON messenger_messages (delivered_at)');

        // Doctrine migration versions table
        $this->addSql('CREATE TABLE IF NOT EXISTS doctrine_migration_versions (
            version VARCHAR(191) NOT NULL PRIMARY KEY,
            executed_at DATETIME DEFAULT NULL,
            execution_time INTEGER DEFAULT NULL
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS payment_system');
        $this->addSql('DROP TABLE IF EXISTS notifications');
        $this->addSql('DROP TABLE IF EXISTS admin_accounts');
        $this->addSql('DROP TABLE IF EXISTS transparency_dashboard');
        $this->addSql('DROP TABLE IF EXISTS gps_map');
        $this->addSql('DROP TABLE IF EXISTS transactions');
        $this->addSql('DROP TABLE IF EXISTS events');
        $this->addSql('DROP TABLE IF EXISTS donations');
        $this->addSql('DROP TABLE IF EXISTS recycling_buyers');
        $this->addSql('DROP TABLE IF EXISTS waste_collection');
        $this->addSql('DROP TABLE IF EXISTS users');
        $this->addSql('DROP TABLE IF EXISTS messenger_messages');
    }
}

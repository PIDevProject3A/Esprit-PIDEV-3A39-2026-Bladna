<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260204174042 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__donations AS SELECT id, user_id, amount, donation_type, donation_date, transaction_status FROM donations');
        $this->addSql('DROP TABLE donations');
        $this->addSql('CREATE TABLE donations (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, amount NUMERIC(10, 2) NOT NULL, donation_type VARCHAR(255) NOT NULL, donation_date DATETIME NOT NULL, transaction_status VARCHAR(255) NOT NULL, CONSTRAINT fk_donations_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO donations (id, user_id, amount, donation_type, donation_date, transaction_status) SELECT id, user_id, amount, donation_type, donation_date, transaction_status FROM __temp__donations');
        $this->addSql('DROP TABLE __temp__donations');
        $this->addSql('CREATE INDEX IDX_CDE98962A76ED395 ON donations (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__events AS SELECT id, name, description, event_date, location, organizer_id, budget, status, photos FROM events');
        $this->addSql('DROP TABLE events');
        $this->addSql('CREATE TABLE events (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description CLOB DEFAULT NULL, event_date DATETIME NOT NULL, location VARCHAR(255) NOT NULL, organizer_id INTEGER NOT NULL, budget NUMERIC(10, 2) DEFAULT NULL, status VARCHAR(255) NOT NULL, photos CLOB DEFAULT NULL, CONSTRAINT fk_events_organizer FOREIGN KEY (organizer_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO events (id, name, description, event_date, location, organizer_id, budget, status, photos) SELECT id, name, description, event_date, location, organizer_id, budget, status, photos FROM __temp__events');
        $this->addSql('DROP TABLE __temp__events');
        $this->addSql('CREATE INDEX IDX_5387574A876C4DDA ON events (organizer_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__gps_map AS SELECT id, user_id, gps_location, point_type, distance FROM gps_map');
        $this->addSql('DROP TABLE gps_map');
        $this->addSql('CREATE TABLE gps_map (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, gps_location VARCHAR(255) NOT NULL, point_type VARCHAR(255) NOT NULL, distance DOUBLE PRECISION DEFAULT NULL, CONSTRAINT fk_gps_map_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO gps_map (id, user_id, gps_location, point_type, distance) SELECT id, user_id, gps_location, point_type, distance FROM __temp__gps_map');
        $this->addSql('DROP TABLE __temp__gps_map');
        $this->addSql('CREATE INDEX IDX_99AF5696A76ED395 ON gps_map (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__notifications AS SELECT id, user_id, message, notification_type, sent_at, read_status FROM notifications');
        $this->addSql('DROP TABLE notifications');
        $this->addSql('CREATE TABLE notifications (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, message CLOB NOT NULL, notification_type VARCHAR(255) NOT NULL, sent_at DATETIME NOT NULL, read_status VARCHAR(255) NOT NULL, CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO notifications (id, user_id, message, notification_type, sent_at, read_status) SELECT id, user_id, message, notification_type, sent_at, read_status FROM __temp__notifications');
        $this->addSql('DROP TABLE __temp__notifications');
        $this->addSql('CREATE INDEX IDX_6000B0D3A76ED395 ON notifications (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__payment_system AS SELECT id, user_id, amount, payment_method, payment_status, transaction_id FROM payment_system');
        $this->addSql('DROP TABLE payment_system');
        $this->addSql('CREATE TABLE payment_system (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, amount NUMERIC(10, 2) NOT NULL, payment_method VARCHAR(255) NOT NULL, payment_status VARCHAR(255) NOT NULL, transaction_id INTEGER DEFAULT NULL, CONSTRAINT fk_payment_system_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT fk_payment_system_transaction FOREIGN KEY (transaction_id) REFERENCES transactions (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO payment_system (id, user_id, amount, payment_method, payment_status, transaction_id) SELECT id, user_id, amount, payment_method, payment_status, transaction_id FROM __temp__payment_system');
        $this->addSql('DROP TABLE __temp__payment_system');
        $this->addSql('CREATE INDEX IDX_EC758A1DA76ED395 ON payment_system (user_id)');
        $this->addSql('CREATE INDEX IDX_EC758A1D2FC0CB0F ON payment_system (transaction_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__recycling_buyers AS SELECT id, user_id, buyer_type, gps_location, conditions, contact_phone, contact_email, website FROM recycling_buyers');
        $this->addSql('DROP TABLE recycling_buyers');
        $this->addSql('CREATE TABLE recycling_buyers (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, buyer_type VARCHAR(255) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, conditions VARCHAR(255) DEFAULT NULL, contact_phone VARCHAR(255) DEFAULT NULL, contact_email VARCHAR(255) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, CONSTRAINT fk_recycling_buyers_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO recycling_buyers (id, user_id, buyer_type, gps_location, conditions, contact_phone, contact_email, website) SELECT id, user_id, buyer_type, gps_location, conditions, contact_phone, contact_email, website FROM __temp__recycling_buyers');
        $this->addSql('DROP TABLE __temp__recycling_buyers');
        $this->addSql('CREATE INDEX IDX_43DB196FA76ED395 ON recycling_buyers (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transactions AS SELECT id, amount, transaction_type, transaction_date, source_user_id, target_user_id, payment_status FROM transactions');
        $this->addSql('DROP TABLE transactions');
        $this->addSql('CREATE TABLE transactions (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, amount NUMERIC(10, 2) NOT NULL, transaction_type VARCHAR(255) NOT NULL, transaction_date DATETIME NOT NULL, source_user_id INTEGER NOT NULL, target_user_id INTEGER NOT NULL, payment_status VARCHAR(255) NOT NULL, CONSTRAINT fk_transactions_source_user FOREIGN KEY (source_user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT fk_transactions_target_user FOREIGN KEY (target_user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO transactions (id, amount, transaction_type, transaction_date, source_user_id, target_user_id, payment_status) SELECT id, amount, transaction_type, transaction_date, source_user_id, target_user_id, payment_status FROM __temp__transactions');
        $this->addSql('DROP TABLE __temp__transactions');
        $this->addSql('CREATE INDEX IDX_EAA81A4CEEB16BFD ON transactions (source_user_id)');
        $this->addSql('CREATE INDEX IDX_EAA81A4C6C066AFE ON transactions (target_user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, total_waste_collected DOUBLE PRECISION DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
        $this->addSql('CREATE TEMPORARY TABLE __temp__users AS SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at FROM users');
        $this->addSql('DROP TABLE users');
        $this->addSql('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, user_type VARCHAR(255) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, payment_account VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO users (id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at) SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at FROM __temp__users');
        $this->addSql('DROP TABLE __temp__users');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__waste_collection AS SELECT id, user_id, location_name, waste_type, quantity, collection_date, gps_location, status FROM waste_collection');
        $this->addSql('DROP TABLE waste_collection');
        $this->addSql('CREATE TABLE waste_collection (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, location_name VARCHAR(255) NOT NULL, waste_type VARCHAR(255) NOT NULL, quantity DOUBLE PRECISION NOT NULL, collection_date DATETIME NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, status VARCHAR(255) NOT NULL, CONSTRAINT fk_waste_collection_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO waste_collection (id, user_id, location_name, waste_type, quantity, collection_date, gps_location, status) SELECT id, user_id, location_name, waste_type, quantity, collection_date, gps_location, status FROM __temp__waste_collection');
        $this->addSql('DROP TABLE __temp__waste_collection');
        $this->addSql('CREATE INDEX IDX_9DD22100A76ED395 ON waste_collection (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__messenger_messages AS SELECT id, body, headers, queue_name, created_at, available_at, delivered_at FROM messenger_messages');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('INSERT INTO messenger_messages (id, body, headers, queue_name, created_at, available_at, delivered_at) SELECT id, body, headers, queue_name, created_at, available_at, delivered_at FROM __temp__messenger_messages');
        $this->addSql('DROP TABLE __temp__messenger_messages');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__donations AS SELECT id, amount, donation_type, donation_date, transaction_status, user_id FROM donations');
        $this->addSql('DROP TABLE donations');
        $this->addSql('CREATE TABLE donations (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, amount NUMERIC(10, 2) NOT NULL, donation_type VARCHAR(50) NOT NULL, donation_date DATETIME NOT NULL, transaction_status VARCHAR(50) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_CDE98962A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO donations (id, amount, donation_type, donation_date, transaction_status, user_id) SELECT id, amount, donation_type, donation_date, transaction_status, user_id FROM __temp__donations');
        $this->addSql('DROP TABLE __temp__donations');
        $this->addSql('CREATE INDEX idx_donations_user ON donations (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__events AS SELECT id, name, description, event_date, location, budget, status, photos, organizer_id FROM events');
        $this->addSql('DROP TABLE events');
        $this->addSql('CREATE TABLE events (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, name VARCHAR(255) NOT NULL, description CLOB DEFAULT NULL, event_date DATETIME NOT NULL, location VARCHAR(255) NOT NULL, budget NUMERIC(10, 2) DEFAULT NULL, status VARCHAR(50) NOT NULL, photos CLOB DEFAULT NULL, organizer_id INTEGER NOT NULL, CONSTRAINT FK_5387574A876C4DDA FOREIGN KEY (organizer_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO events (id, name, description, event_date, location, budget, status, photos, organizer_id) SELECT id, name, description, event_date, location, budget, status, photos, organizer_id FROM __temp__events');
        $this->addSql('DROP TABLE __temp__events');
        $this->addSql('CREATE INDEX idx_events_organizer ON events (organizer_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__gps_map AS SELECT id, gps_location, point_type, distance, user_id FROM gps_map');
        $this->addSql('DROP TABLE gps_map');
        $this->addSql('CREATE TABLE gps_map (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, gps_location VARCHAR(255) NOT NULL, point_type VARCHAR(50) NOT NULL, distance DOUBLE PRECISION DEFAULT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_99AF5696A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO gps_map (id, gps_location, point_type, distance, user_id) SELECT id, gps_location, point_type, distance, user_id FROM __temp__gps_map');
        $this->addSql('DROP TABLE __temp__gps_map');
        $this->addSql('CREATE INDEX idx_gps_map_user ON gps_map (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__messenger_messages AS SELECT id, body, headers, queue_name, created_at, available_at, delivered_at FROM messenger_messages');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('INSERT INTO messenger_messages (id, body, headers, queue_name, created_at, available_at, delivered_at) SELECT id, body, headers, queue_name, created_at, available_at, delivered_at FROM __temp__messenger_messages');
        $this->addSql('DROP TABLE __temp__messenger_messages');
        $this->addSql('CREATE INDEX idx_messenger_messages_delivered_at ON messenger_messages (delivered_at)');
        $this->addSql('CREATE INDEX idx_messenger_messages_available_at ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX idx_messenger_messages_queue_name ON messenger_messages (queue_name)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__notifications AS SELECT id, message, notification_type, sent_at, read_status, user_id FROM notifications');
        $this->addSql('DROP TABLE notifications');
        $this->addSql('CREATE TABLE notifications (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, message CLOB NOT NULL, notification_type VARCHAR(50) NOT NULL, sent_at DATETIME NOT NULL, read_status VARCHAR(50) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_6000B0D3A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO notifications (id, message, notification_type, sent_at, read_status, user_id) SELECT id, message, notification_type, sent_at, read_status, user_id FROM __temp__notifications');
        $this->addSql('DROP TABLE __temp__notifications');
        $this->addSql('CREATE INDEX idx_notifications_user ON notifications (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__payment_system AS SELECT id, amount, payment_method, payment_status, user_id, transaction_id FROM payment_system');
        $this->addSql('DROP TABLE payment_system');
        $this->addSql('CREATE TABLE payment_system (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, amount NUMERIC(10, 2) NOT NULL, payment_method VARCHAR(50) NOT NULL, payment_status VARCHAR(50) NOT NULL, user_id INTEGER NOT NULL, transaction_id INTEGER DEFAULT NULL, CONSTRAINT FK_EC758A1DA76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_EC758A1D2FC0CB0F FOREIGN KEY (transaction_id) REFERENCES transactions (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO payment_system (id, amount, payment_method, payment_status, user_id, transaction_id) SELECT id, amount, payment_method, payment_status, user_id, transaction_id FROM __temp__payment_system');
        $this->addSql('DROP TABLE __temp__payment_system');
        $this->addSql('CREATE INDEX idx_payment_system_transaction ON payment_system (transaction_id)');
        $this->addSql('CREATE INDEX idx_payment_system_user ON payment_system (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__recycling_buyers AS SELECT id, buyer_type, gps_location, conditions, contact_phone, contact_email, website, user_id FROM recycling_buyers');
        $this->addSql('DROP TABLE recycling_buyers');
        $this->addSql('CREATE TABLE recycling_buyers (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, buyer_type VARCHAR(50) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, conditions VARCHAR(255) DEFAULT NULL, contact_phone VARCHAR(255) DEFAULT NULL, contact_email VARCHAR(255) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_43DB196FA76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO recycling_buyers (id, buyer_type, gps_location, conditions, contact_phone, contact_email, website, user_id) SELECT id, buyer_type, gps_location, conditions, contact_phone, contact_email, website, user_id FROM __temp__recycling_buyers');
        $this->addSql('DROP TABLE __temp__recycling_buyers');
        $this->addSql('CREATE INDEX idx_recycling_buyers_user ON recycling_buyers (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transactions AS SELECT id, amount, transaction_type, transaction_date, payment_status, source_user_id, target_user_id FROM transactions');
        $this->addSql('DROP TABLE transactions');
        $this->addSql('CREATE TABLE transactions (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, amount NUMERIC(10, 2) NOT NULL, transaction_type VARCHAR(50) NOT NULL, transaction_date DATETIME NOT NULL, payment_status VARCHAR(50) NOT NULL, source_user_id INTEGER NOT NULL, target_user_id INTEGER NOT NULL, CONSTRAINT FK_EAA81A4CEEB16BFD FOREIGN KEY (source_user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_EAA81A4C6C066AFE FOREIGN KEY (target_user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO transactions (id, amount, transaction_type, transaction_date, payment_status, source_user_id, target_user_id) SELECT id, amount, transaction_type, transaction_date, payment_status, source_user_id, target_user_id FROM __temp__transactions');
        $this->addSql('DROP TABLE __temp__transactions');
        $this->addSql('CREATE INDEX idx_transactions_target_user ON transactions (target_user_id)');
        $this->addSql('CREATE INDEX idx_transactions_source_user ON transactions (source_user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__transparency_dashboard AS SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM transparency_dashboard');
        $this->addSql('DROP TABLE transparency_dashboard');
        $this->addSql('CREATE TABLE transparency_dashboard (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, total_waste_collected DOUBLE PRECISION DEFAULT NULL, total_amount_raised NUMERIC(10, 2) DEFAULT NULL, total_trees_planted INTEGER DEFAULT NULL, events_planned INTEGER DEFAULT NULL, budget_allocated NUMERIC(10, 2) DEFAULT NULL, budget_used NUMERIC(10, 2) DEFAULT NULL)');
        $this->addSql('INSERT INTO transparency_dashboard (id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used) SELECT id, total_waste_collected, total_amount_raised, total_trees_planted, events_planned, budget_allocated, budget_used FROM __temp__transparency_dashboard');
        $this->addSql('DROP TABLE __temp__transparency_dashboard');
        $this->addSql('CREATE TEMPORARY TABLE __temp__users AS SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at FROM "users"');
        $this->addSql('DROP TABLE "users"');
        $this->addSql('CREATE TABLE "users" (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, user_type VARCHAR(50) NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, payment_account VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO "users" (id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at) SELECT id, first_name, last_name, email, password, user_type, gps_location, profile_picture, payment_account, created_at, updated_at FROM __temp__users');
        $this->addSql('DROP TABLE __temp__users');
        $this->addSql('CREATE TEMPORARY TABLE __temp__waste_collection AS SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, user_id FROM waste_collection');
        $this->addSql('DROP TABLE waste_collection');
        $this->addSql('CREATE TABLE waste_collection (id INTEGER PRIMARY KEY AUTOINCREMENT DEFAULT NULL, location_name VARCHAR(255) NOT NULL, waste_type VARCHAR(50) NOT NULL, quantity DOUBLE PRECISION NOT NULL, collection_date DATETIME NOT NULL, gps_location VARCHAR(255) DEFAULT NULL, status VARCHAR(50) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_9DD22100A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO waste_collection (id, location_name, waste_type, quantity, collection_date, gps_location, status, user_id) SELECT id, location_name, waste_type, quantity, collection_date, gps_location, status, user_id FROM __temp__waste_collection');
        $this->addSql('DROP TABLE __temp__waste_collection');
        $this->addSql('CREATE INDEX idx_waste_collection_user ON waste_collection (user_id)');
    }
}

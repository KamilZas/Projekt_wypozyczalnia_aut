<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251208171957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initial schema for SQLite (user, car, reservation)';
    }

    public function up(Schema $schema): void
    {
        // USER
        $this->addSql('
            CREATE TABLE user (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                email VARCHAR(180) NOT NULL,
                roles JSON NOT NULL,
                password VARCHAR(255) NOT NULL
            )
        ');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_EMAIL ON user (email)');

        // CAR
        $this->addSql('
            CREATE TABLE car (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                brand VARCHAR(255) NOT NULL,
                model VARCHAR(255) NOT NULL,
                registration_number VARCHAR(255) NOT NULL,
                year INTEGER NOT NULL,
                transmission VARCHAR(255) NOT NULL,
                fuel_type VARCHAR(255) NOT NULL,
                seats INTEGER NOT NULL,
                class VARCHAR(255) NOT NULL,
                price_per_day DOUBLE PRECISION NOT NULL,
                status VARCHAR(255) NOT NULL
            )
        ');

        // RESERVATION
        $this->addSql('
            CREATE TABLE reservation (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,

                start_date DATETIME NOT NULL,
                end_date DATETIME NOT NULL,
                pick_up_location VARCHAR(255) NOT NULL,
                drop_off_location VARCHAR(255) NOT NULL,
                total_price DOUBLE PRECISION NOT NULL,
                status VARCHAR(255) NOT NULL,
                created_at DATETIME NOT NULL,

                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(120) NOT NULL,
                phone_number VARCHAR(40) NOT NULL,

                user_id INTEGER DEFAULT NULL,
                car_id INTEGER DEFAULT NULL
            )
        ');

        // FOREIGN KEYS
        $this->addSql('
            CREATE INDEX IDX_RESERVATION_USER ON reservation (user_id)
        ');
        $this->addSql('
            CREATE INDEX IDX_RESERVATION_CAR ON reservation (car_id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE car');
        $this->addSql('DROP TABLE user');
    }
}

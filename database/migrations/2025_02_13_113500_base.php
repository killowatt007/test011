<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE TABLE clients (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                account_number VARCHAR(100) NOT NULL UNIQUE,
                name VARCHAR(255) NOT NULL,
                surname VARCHAR(255),
                patronymic VARCHAR(255),
                flat_number VARCHAR(50),
                building_id INT UNSIGNED NOT NULL,
                rate_id INT UNSIGNED NOT NULL,
                status_id INT UNSIGNED NOT NULL,
                balance INT DEFAULT 0,
                phone VARCHAR(100),
                email VARCHAR(255),
                connection_at TIMESTAMP NOT NULL,
                disabled_at DATE,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE buildings (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                number VARCHAR(10) UNIQUE,
                district_id INT UNSIGNED NOT NULL,
                street_id INT UNSIGNED NOT NULL,
                house_number VARCHAR(50) NOT NULL,
                entrance VARCHAR(50),
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE districts (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE streets (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                district_id INT UNSIGNED NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE accruals (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                amount INT UNSIGNED NOT NULL,
                client_id INT UNSIGNED NOT NULL,
                accrual_at DATE NOT NULL,
                period_from_at DATE NOT NULL,
                period_to_at DATE NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE payments (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                amount INT UNSIGNED NOT NULL,
                client_id INT UNSIGNED NOT NULL,
                method_id INT UNSIGNED NOT NULL,
                type INT UNSIGNED NOT NULL,
                payment_at DATE NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE rates (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                value DECIMAL(10) NOT NULL UNIQUE,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE promos (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                starts_at TIMESTAMP NOT NULL,
                expires_at TIMESTAMP NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE promo_items (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                rate_id INT UNSIGNED NOT NULL,
                required_payment INT UNSIGNED NOT NULL,
                promo_amount INT UNSIGNED NOT NULL,
                promo_id INT UNSIGNED NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE payment_methods (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                undeletable TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE journal_events (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                event VARCHAR(50) NOT NULL,
                category VARCHAR(50) NOT NULL,
                model VARCHAR(50),
                model_id INT UNSIGNED,
                data TEXT,
                source VARCHAR(10) NOT NULL,
                user_id INT UNSIGNED,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE request_items (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                number VARCHAR(10) UNIQUE,
                assignee_id INT UNSIGNED NOT NULL,
                note TEXT,
                contact_source VARCHAR(20) NOT NULL,
                client_id INT UNSIGNED,
                custom_address TEXT,
                phone VARCHAR(20),
                priority INT UNSIGNED NOT NULL,
                building_id INT UNSIGNED,
                status_id INT UNSIGNED NOT NULL,
                canceled_at TIMESTAMP DEFAULT NULL,
                completed_at TIMESTAMP DEFAULT NULL,
                send_at TIMESTAMP DEFAULT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE settings (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                rate_invoice_type VARCHAR(50),
                sum_invoice_type VARCHAR(50),
                request_expired_days_low INT UNSIGNED,
                request_expired_days_medium INT UNSIGNED,
                request_expired_days_high INT UNSIGNED,
                time_zone VARCHAR(50),
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE notes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                model VARCHAR(50),
                model_id INT UNSIGNED,
                note TEXT,
                type INT UNSIGNED NOT NULL,
                user_id INT UNSIGNED,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE registry_formats (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                payment_type_id INT UNSIGNED NOT NULL,
                placeholder_data TEXT,
                row_first_line INT UNSIGNED NOT NULL,
                col_account_number INT UNSIGNED NOT NULL,
                col_amount INT UNSIGNED NOT NULL,
                col_date INT UNSIGNED,
                col_fio INT UNSIGNED,
                col_address INT UNSIGNED,
                col_purpose INT UNSIGNED,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE receipt_templates (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                data TEXT,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL
            )
        ");

        DB::statement("
            CREATE TABLE taggables (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                tag VARCHAR(255) NOT NULL,
                taggable_id INT UNSIGNED NOT NULL,
                taggable_type VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,
                UNIQUE KEY unique_taggable (tag, taggable_id, taggable_type)
            )
        ");

        DB::statement("
            CREATE TABLE notifications (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                type VARCHAR(50) NOT NULL,
                category VARCHAR(50) NOT NULL,
                model VARCHAR(50),
                model_id INT UNSIGNED,
                extra TEXT,
                status_id INT UNSIGNED NOT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL
            )
        ");

//        DB::statement("
//            CREATE TABLE companies (
//                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//                type VARCHAR(50) NOT NULL,
//                entity VARCHAR(50) NOT NULL,
//                entity_id INT UNSIGNED NOT NULL,
//                data TEXT,
//                created_at TIMESTAMP NOT NULL,
//                updated_at TIMESTAMP DEFAULT NULL
//            )
//        ");
    }

    public function down(): void
    {
    }
};

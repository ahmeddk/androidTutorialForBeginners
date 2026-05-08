<?php

if (!defined('ABSPATH')) {
    exit;
}

class QLVK_DB
{
    /**
     * Create core Qlivik tables on activation.
     */
    public static function activate(): void
    {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset = $wpdb->get_charset_collate();
        $prefix = $wpdb->prefix . 'qlvk_';

        $tables = [
            "CREATE TABLE {$prefix}businesses (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                owner_user_id BIGINT UNSIGNED NOT NULL,
                business_type TINYINT UNSIGNED NOT NULL,
                name VARCHAR(191) NOT NULL,
                category VARCHAR(100) NOT NULL,
                email VARCHAR(191) NOT NULL,
                mobile VARCHAR(50) NOT NULL,
                address_line_1 VARCHAR(191) NULL,
                city VARCHAR(100) NULL,
                state VARCHAR(100) NULL,
                postal_code VARCHAR(20) NULL,
                country_code CHAR(2) NULL,
                latitude DECIMAL(10,8) NULL,
                longitude DECIMAL(11,8) NULL,
                service_radius_km INT UNSIGNED NULL,
                profile_completeness_score TINYINT UNSIGNED NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY owner_user_id (owner_user_id),
                KEY category (category),
                KEY city (city),
                KEY is_active (is_active)
            ) {$charset};",
            "CREATE TABLE {$prefix}business_services (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                name VARCHAR(191) NOT NULL,
                description TEXT NULL,
                price_cents INT UNSIGNED NOT NULL,
                duration_minutes SMALLINT UNSIGNED NOT NULL,
                location_type VARCHAR(50) NOT NULL,
                requires_deposit TINYINT(1) NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY is_active (is_active)
            ) {$charset};",
            "CREATE TABLE {$prefix}business_hours (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                weekday TINYINT UNSIGNED NOT NULL,
                opens_at TIME NULL,
                closes_at TIME NULL,
                is_closed TINYINT(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (id),
                UNIQUE KEY business_day (business_id, weekday)
            ) {$charset};",
            "CREATE TABLE {$prefix}business_competitors (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                competitor_name VARCHAR(191) NOT NULL,
                competitor_url VARCHAR(255) NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id)
            ) {$charset};",
            "CREATE TABLE {$prefix}customers (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                wp_user_id BIGINT UNSIGNED NULL,
                full_name VARCHAR(191) NOT NULL,
                email VARCHAR(191) NOT NULL,
                mobile VARCHAR(50) NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY wp_user_id (wp_user_id),
                KEY email (email)
            ) {$charset};",
            "CREATE TABLE {$prefix}messages (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                customer_id BIGINT UNSIGNED NOT NULL,
                sender_type VARCHAR(20) NOT NULL,
                body TEXT NOT NULL,
                ai_draft TINYINT(1) NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY customer_id (customer_id),
                KEY created_at (created_at)
            ) {$charset};",
            "CREATE TABLE {$prefix}appointments (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                customer_id BIGINT UNSIGNED NOT NULL,
                service_id BIGINT UNSIGNED NOT NULL,
                starts_at DATETIME NOT NULL,
                ends_at DATETIME NOT NULL,
                status VARCHAR(50) NOT NULL,
                total_cents INT UNSIGNED NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY customer_id (customer_id),
                KEY starts_at (starts_at),
                KEY status (status)
            ) {$charset};",
            "CREATE TABLE {$prefix}reviews (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                customer_id BIGINT UNSIGNED NOT NULL,
                rating TINYINT UNSIGNED NOT NULL,
                review_text TEXT NULL,
                ai_summary TEXT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY customer_id (customer_id),
                KEY rating (rating)
            ) {$charset};",
            "CREATE TABLE {$prefix}qlivik_posts (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                post_type VARCHAR(50) NOT NULL,
                content LONGTEXT NOT NULL,
                publish_at DATETIME NOT NULL,
                status VARCHAR(50) NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY publish_at (publish_at),
                KEY status (status)
            ) {$charset};",
            "CREATE TABLE {$prefix}localcoins (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                customer_id BIGINT UNSIGNED NOT NULL,
                delta INT NOT NULL,
                reason VARCHAR(100) NOT NULL,
                reference_id BIGINT UNSIGNED NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY customer_id (customer_id),
                KEY reason (reason),
                KEY created_at (created_at)
            ) {$charset};",
            "CREATE TABLE {$prefix}localcoin_ads (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                ad_type VARCHAR(50) NOT NULL,
                budget_cents INT UNSIGNED NOT NULL,
                status VARCHAR(50) NOT NULL,
                started_at DATETIME NULL,
                ended_at DATETIME NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY status (status)
            ) {$charset};",
            "CREATE TABLE {$prefix}intelligence_data (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                data_type VARCHAR(100) NOT NULL,
                payload LONGTEXT NOT NULL,
                week_start DATE NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY data_type (data_type),
                KEY week_start (week_start)
            ) {$charset};",
            "CREATE TABLE {$prefix}recommendations (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_id BIGINT UNSIGNED NOT NULL,
                title VARCHAR(191) NOT NULL,
                data_snapshot LONGTEXT NOT NULL,
                prediction LONGTEXT NOT NULL,
                action_steps LONGTEXT NOT NULL,
                outcome_status VARCHAR(50) NOT NULL DEFAULT 'pending',
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY business_id (business_id),
                KEY outcome_status (outcome_status)
            ) {$charset};",
            "CREATE TABLE {$prefix}city_unlock (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                city_slug VARCHAR(120) NOT NULL,
                city_name VARCHAR(191) NOT NULL,
                active_business_count INT UNSIGNED NOT NULL DEFAULT 0,
                unlock_threshold INT UNSIGNED NOT NULL DEFAULT 15,
                unlocked_at DATETIME NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY city_slug (city_slug)
            ) {$charset};",
            "CREATE TABLE {$prefix}referrals (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                referrer_business_id BIGINT UNSIGNED NOT NULL,
                referred_email VARCHAR(191) NOT NULL,
                referred_business_id BIGINT UNSIGNED NULL,
                reward_status VARCHAR(50) NOT NULL DEFAULT 'pending',
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY referrer_business_id (referrer_business_id),
                KEY referred_business_id (referred_business_id),
                KEY reward_status (reward_status)
            ) {$charset};",
            "CREATE TABLE {$prefix}api_config (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                provider VARCHAR(100) NOT NULL,
                api_key TEXT NOT NULL,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                updated_by BIGINT UNSIGNED NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY provider (provider),
                KEY is_active (is_active)
            ) {$charset};",
            "CREATE TABLE {$prefix}platform_reports (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                report_type VARCHAR(100) NOT NULL,
                report_date DATE NOT NULL,
                payload LONGTEXT NOT NULL,
                urgency VARCHAR(50) NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY report_type (report_type),
                KEY report_date (report_date)
            ) {$charset};",
            "CREATE TABLE {$prefix}audit_log (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                actor_user_id BIGINT UNSIGNED NULL,
                action VARCHAR(191) NOT NULL,
                entity_type VARCHAR(100) NOT NULL,
                entity_id BIGINT UNSIGNED NULL,
                details LONGTEXT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY actor_user_id (actor_user_id),
                KEY entity_type (entity_type),
                KEY created_at (created_at)
            ) {$charset};",
        ];

        foreach ($tables as $schema) {
            dbDelta($schema);
        }
    }
}

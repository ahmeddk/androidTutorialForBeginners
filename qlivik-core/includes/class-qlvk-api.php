<?php

if (!defined('ABSPATH')) {
    exit;
}

class QLVK_API
{
    public function register_routes(): void
    {
        register_rest_route('qlivik/v1', '/health', [
            'methods' => 'GET',
            'callback' => [$this, 'health'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function health(): WP_REST_Response
    {
        global $wpdb;

        $prefix = $wpdb->prefix . 'qlvk_';
        $table_count = 0;

        $required_tables = [
            'businesses',
            'business_services',
            'business_hours',
            'business_competitors',
            'customers',
            'messages',
            'appointments',
            'reviews',
            'qlivik_posts',
            'localcoins',
            'localcoin_ads',
            'intelligence_data',
            'recommendations',
            'city_unlock',
            'referrals',
            'api_config',
            'platform_reports',
            'audit_log',
        ];

        foreach ($required_tables as $table) {
            $full_table = $prefix . $table;
            $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $full_table));
            if ($exists === $full_table) {
                $table_count++;
            }
        }

        return new WP_REST_Response([
            'plugin' => 'qlivik-core',
            'version' => QLVK_PLUGIN_VERSION,
            'status' => $table_count === count($required_tables) ? 'healthy' : 'degraded',
            'tables_ready' => $table_count,
            'tables_required' => count($required_tables),
            'timestamp_utc' => gmdate('c'),
        ]);
    }
}

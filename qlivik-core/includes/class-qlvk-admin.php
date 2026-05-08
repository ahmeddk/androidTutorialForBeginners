<?php

if (!defined('ABSPATH')) {
    exit;
}

class QLVK_Admin
{
    public function register_menu(): void
    {
        add_menu_page(
            'Qlivik Admin',
            'Qlivik',
            'manage_options',
            'qlvk-admin',
            [$this, 'render_api_settings_page'],
            'dashicons-chart-area',
            58
        );
    }

    public function render_api_settings_page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $this->handle_submit();
        $providers = $this->get_providers();

        echo '<div class="wrap">';
        echo '<h1>Qlivik API Management Panel</h1>';
        echo '<p>Store and rotate external API keys without hardcoding.</p>';
        echo '<form method="post">';
        wp_nonce_field('qlvk_save_api_config', 'qlvk_nonce');

        foreach ($providers as $provider) {
            $label = esc_html(ucfirst(str_replace('_', ' ', $provider)));
            $value = esc_attr($this->get_provider_key($provider));
            echo '<table class="form-table"><tbody>';
            echo '<tr><th scope="row"><label for="qlvk_' . esc_attr($provider) . '">' . $label . ' API Key</label></th>';
            echo '<td><input type="password" id="qlvk_' . esc_attr($provider) . '" name="qlvk_api[' . esc_attr($provider) . ']" value="' . $value . '" class="regular-text" autocomplete="off" /></td></tr>';
            echo '</tbody></table>';
        }

        submit_button('Save API Keys');
        echo '</form>';
        echo '</div>';
    }

    private function handle_submit(): void
    {
        if (!isset($_POST['qlvk_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['qlvk_nonce'])), 'qlvk_save_api_config')) {
            return;
        }

        if (!isset($_POST['qlvk_api']) || !is_array($_POST['qlvk_api'])) {
            return;
        }

        foreach ($_POST['qlvk_api'] as $provider => $key) {
            $clean_provider = sanitize_key($provider);
            $clean_key = sanitize_text_field(wp_unslash($key));

            if ($clean_provider === '' || $clean_key === '') {
                continue;
            }

            $this->upsert_provider_key($clean_provider, $clean_key);
        }

        echo '<div class="notice notice-success"><p>Qlivik API settings saved.</p></div>';
    }

    /**
     * @return string[]
     */
    private function get_providers(): array
    {
        return [
            'openai',
            'gemini',
            'stripe',
            'google_maps',
            'google_calendar',
            'calendly',
            'twilio',
            'brevo',
        ];
    }

    private function get_provider_key(string $provider): string
    {
        global $wpdb;

        $table = $wpdb->prefix . 'qlvk_api_config';

        $value = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT api_key FROM {$table} WHERE provider = %s LIMIT 1",
                $provider
            )
        );

        return is_string($value) ? $value : '';
    }

    private function upsert_provider_key(string $provider, string $api_key): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'qlvk_api_config';
        $now = current_time('mysql', true);

        $existing = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT id FROM {$table} WHERE provider = %s LIMIT 1",
                $provider
            )
        );

        if ($existing) {
            $wpdb->update(
                $table,
                [
                    'api_key' => $api_key,
                    'updated_by' => get_current_user_id(),
                    'updated_at' => $now,
                    'is_active' => 1,
                ],
                ['id' => (int) $existing],
                ['%s', '%d', '%s', '%d'],
                ['%d']
            );

            return;
        }

        $wpdb->insert(
            $table,
            [
                'provider' => $provider,
                'api_key' => $api_key,
                'is_active' => 1,
                'updated_by' => get_current_user_id(),
                'updated_at' => $now,
            ],
            ['%s', '%s', '%d', '%d', '%s']
        );
    }
}

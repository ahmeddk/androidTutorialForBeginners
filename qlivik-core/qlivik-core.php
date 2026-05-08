<?php
/**
 * Plugin Name: Qlivik Core
 * Description: Core platform plugin for the Qlivik two-sided business growth platform.
 * Version: 0.1.0
 * Author: Qlivik
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('QLVK_PLUGIN_VERSION', '0.1.0');
define('QLVK_PLUGIN_FILE', __FILE__);
define('QLVK_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('QLVK_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once QLVK_PLUGIN_PATH . 'includes/class-qlvk-db.php';
require_once QLVK_PLUGIN_PATH . 'includes/class-qlvk-api.php';
require_once QLVK_PLUGIN_PATH . 'includes/class-qlvk-admin.php';
require_once QLVK_PLUGIN_PATH . 'includes/class-qlvk-plugin.php';

register_activation_hook(QLVK_PLUGIN_FILE, ['QLVK_DB', 'activate']);

QLVK_Plugin::instance();

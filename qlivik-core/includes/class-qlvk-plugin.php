<?php

if (!defined('ABSPATH')) {
    exit;
}

class QLVK_Plugin
{
    private static ?QLVK_Plugin $instance = null;

    private QLVK_API $api;

    private QLVK_Admin $admin;

    private function __construct()
    {
        $this->api = new QLVK_API();
        $this->admin = new QLVK_Admin();

        add_action('rest_api_init', [$this->api, 'register_routes']);
        add_action('admin_menu', [$this->admin, 'register_menu']);
    }

    public static function instance(): QLVK_Plugin
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }
}

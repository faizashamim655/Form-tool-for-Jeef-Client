<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BHG_Accident_Intake_Pro_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'Buckhead Intake Pro', 'buckhead-accident-intake-pro' ),
            __( 'Buckhead Intake', 'buckhead-accident-intake-pro' ),
            'manage_options',
            'bhg-accident-intake',
            array( $this, 'render_settings_page' ),
            'dashicons-clipboard',
            25
        );
    }

    public function register_settings() {
        register_setting( 'bhg_accident_intake_settings', 'bhg_zapier_webhook_url', array(
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => 'https://hooks.zapier.com/hooks/catch/10706828/463iagk/'
        ) );
    }

    public function render_settings_page() {
        require_once BHG_INTAKE_PLUGIN_DIR . 'admin/views/settings.php';
    }
}

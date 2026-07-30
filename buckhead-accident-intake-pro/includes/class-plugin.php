<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BHG_Accident_Intake_Pro_Plugin {
    private static $instance = null;

    public $database;
    public $admin;
    public $form;
    public $webhook;

    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->includes();
        $this->init();
    }

    private function includes() {
        require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-database.php';
        require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-admin.php';
        require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-form.php';
        require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-webhook.php';
    }

    private function init() {
        $this->database = new BHG_Accident_Intake_Pro_Database();
        $this->admin    = new BHG_Accident_Intake_Pro_Admin();
        $this->form     = new BHG_Accident_Intake_Pro_Form();
        $this->webhook  = new BHG_Accident_Intake_Pro_Webhook();

        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'buckhead-accident-intake-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/../languages' );
    }

    public static function activate() {
        require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-database.php';
        $db = new BHG_Accident_Intake_Pro_Database();
        $db->create_tables();
    }

    public static function deactivate() {
        // Do nothing on deactivate for now, keep data.
    }
}

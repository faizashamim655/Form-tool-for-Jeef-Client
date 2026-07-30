<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BHG_Accident_Intake_Pro_Form {

    public function __construct() {
        add_shortcode( 'bhg_accident_intake', array( $this, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'register_scripts' ) );

        add_action( 'wp_ajax_bhg_submit_intake_form', array( $this, 'handle_form_submission' ) );
        add_action( 'wp_ajax_nopriv_bhg_submit_intake_form', array( $this, 'handle_form_submission' ) );
    }

    public function register_scripts() {
        wp_register_style( 'bhg-intake-style', BHG_INTAKE_PLUGIN_URL . 'assets/css/style.css', array(), BHG_INTAKE_VERSION );
        wp_register_script( 'bhg-intake-script', BHG_INTAKE_PLUGIN_URL . 'assets/js/script.js', array(), BHG_INTAKE_VERSION, true );

        wp_localize_script( 'bhg-intake-script', 'bhg_intake_ajax', array(
            'url'   => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'bhg_intake_nonce' )
        ) );
    }

    public function render_shortcode() {
        wp_enqueue_style( 'bhg-intake-style' );
        wp_enqueue_script( 'bhg-intake-script' );

        ob_start();
        require BHG_INTAKE_PLUGIN_DIR . 'templates/form.php';
        return ob_get_clean();
    }

    public function handle_form_submission() {
        check_ajax_referer( 'bhg_intake_nonce', 'nonce' );

        $data = array(
            'first_name'        => sanitize_text_field( $_POST['first_name'] ?? '' ),
            'last_name'         => sanitize_text_field( $_POST['last_name'] ?? '' ),
            'phone'             => sanitize_text_field( $_POST['phone'] ?? '' ),
            'email'             => sanitize_email( $_POST['email'] ?? '' ),
            'zip'               => sanitize_text_field( $_POST['zip'] ?? '' ),
            'incident_date'     => sanitize_text_field( $_POST['incident_date'] ?? '' ),
            'vehicle_type'      => sanitize_text_field( $_POST['vehicle_type'] ?? '' ),
            'injury_severity'   => sanitize_text_field( $_POST['injury_severity'] ?? '' ),
            'medical_treatment' => sanitize_text_field( $_POST['medical_treatment'] ?? '' ),
            'ambulance_called'  => sanitize_text_field( $_POST['ambulance_called'] ?? '' ),
            'property_damage'   => sanitize_text_field( $_POST['property_damage'] ?? '' ),
            'fault_status'      => sanitize_text_field( $_POST['fault_status'] ?? '' ),
            'description'       => sanitize_textarea_field( $_POST['description'] ?? '' ),
            'current_url'       => sanitize_text_field( $_POST['current_url'] ?? '' ),
            'referring_url'     => sanitize_text_field( $_POST['referring_url'] ?? '' ),
            'landing_url'       => sanitize_text_field( $_POST['landing_url'] ?? '' ),
            'ip_address'        => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent'        => $_SERVER['HTTP_USER_AGENT'] ?? ''
        );

        $plugin = BHG_Accident_Intake_Pro_Plugin::get_instance();
        $insert_id = $plugin->database->insert_lead( $data );

        if ( $insert_id ) {
            // Process Webhook and Emails
            $plugin->webhook->process_lead( $insert_id, $data );

            wp_send_json_success( array( 'message' => 'Form submitted successfully.' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Failed to save lead data.' ) );
        }
    }
}

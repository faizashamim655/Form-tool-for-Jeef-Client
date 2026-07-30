<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BHG_Accident_Intake_Pro_Database {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'accident_intake_leads';
    }

    public function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$this->table_name} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            entry_time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            phone varchar(50) NOT NULL,
            email varchar(100) NOT NULL,
            zip varchar(20) NOT NULL,
            incident_date varchar(100) NOT NULL,
            vehicle_type varchar(100) NOT NULL,
            injury_severity varchar(100) NOT NULL,
            medical_treatment varchar(100) NOT NULL,
            ambulance_called varchar(50) NOT NULL,
            property_damage varchar(100) NOT NULL,
            fault_status varchar(100) NOT NULL,
            description text NOT NULL,
            current_url varchar(255) NOT NULL,
            referring_url varchar(255) NOT NULL,
            landing_url varchar(255) NOT NULL,
            ip_address varchar(100) NOT NULL,
            user_agent varchar(255) NOT NULL,
            webhook_status varchar(50) DEFAULT 'pending' NOT NULL,
            email_status varchar(50) DEFAULT 'pending' NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    public function insert_lead( $data ) {
        global $wpdb;

        $format = array(
            '%s', '%s', '%s', '%s', '%s', // first_name, last_name, phone, email, zip
            '%s', '%s', '%s', '%s', '%s', // incident_date, vehicle_type, injury_severity, medical_treatment, ambulance_called
            '%s', '%s', '%s', '%s', '%s', // property_damage, fault_status, description, current_url, referring_url
            '%s', '%s', '%s'              // landing_url, ip_address, user_agent
        );

        $inserted = $wpdb->insert(
            $this->table_name,
            $data,
            $format
        );

        if ( $inserted ) {
            return $wpdb->insert_id;
        }

        return false;
    }

    public function update_webhook_status( $id, $status ) {
        global $wpdb;
        return $wpdb->update(
            $this->table_name,
            array( 'webhook_status' => $status ),
            array( 'id' => $id ),
            array( '%s' ),
            array( '%d' )
        );
    }

    public function update_email_status( $id, $status ) {
        global $wpdb;
        return $wpdb->update(
            $this->table_name,
            array( 'email_status' => $status ),
            array( 'id' => $id ),
            array( '%s' ),
            array( '%d' )
        );
    }
}

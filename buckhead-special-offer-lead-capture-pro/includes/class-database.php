<?php
/**
 * Database handler.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Database {

	/**
	 * Get table name.
	 *
	 * @return string
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'bhg_special_offer_leads';
	}

	/**
	 * Create custom database table.
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = self::get_table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			created_at datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
			first_name varchar(100) NOT NULL,
			last_name varchar(100) NOT NULL,
			email varchar(100) NOT NULL,
			phone varchar(50) NOT NULL,
			message text,
			source varchar(255),
			landing_url varchar(255),
			current_url varchar(255),
			referrer varchar(255),
			ip_address varchar(50),
			browser varchar(255),
			utm_data text,
			zapier_status varchar(20),
			crm_status varchar(20),
			full_payload longtext,
			PRIMARY KEY  (id)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Insert a lead into the database.
	 *
	 * @param array $data Data to insert.
	 * @return int|false Insert ID on success, false on failure.
	 */
	public static function insert_lead( $data ) {
		global $wpdb;

		$table_name = self::get_table_name();

		$result = $wpdb->insert( $table_name, $data );

		if ( $result ) {
			return $wpdb->insert_id;
		}

		return false;
	}

    /**
     * Update lead statuses.
     *
     * @param int $lead_id
     * @param array $data
     * @return int|false
     */
    public static function update_lead_status( $lead_id, $data ) {
        global $wpdb;
        $table_name = self::get_table_name();
        return $wpdb->update(
            $table_name,
            $data,
            array( 'id' => $lead_id )
        );
    }
}

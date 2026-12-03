<?php
/**
 * Main plugin class.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Plugin {

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		// Initialize classes.
		$form  = new BHG_SO_Form();
		$admin = new BHG_SO_Admin();

		$form->init();
		$admin->init();
	}

	/**
	 * Plugin activation logic.
	 */
	public static function activate() {
		BHG_SO_Database::create_table();
	}
}

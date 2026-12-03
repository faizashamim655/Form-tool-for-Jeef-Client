<?php
/**
 * Plugin Name: Buckhead Special Offer Lead Capture Pro
 * Description: A premium standalone lead capture form replacing Contact Form 7 for SO1 and SO2 landing pages.
 * Version: 1.0.0
 * Author: Buckhead Law Group
 * Text Domain: buckhead-special-offer-lead-capture-pro
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define Plugin Constants.
define( 'BHG_SO_VERSION', '1.0.0' );
define( 'BHG_SO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BHG_SO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include necessary files.
require_once BHG_SO_PLUGIN_DIR . 'includes/class-database.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-email.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-webhook.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-intaker.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-form.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-admin.php';
require_once BHG_SO_PLUGIN_DIR . 'includes/class-plugin.php';

// Initialize the plugin.
function bhg_so_run_plugin() {
	$plugin = new BHG_SO_Plugin();
	$plugin->init();
}
add_action( 'plugins_loaded', 'bhg_so_run_plugin' );

// Register Activation Hook.
register_activation_hook( __FILE__, array( 'BHG_SO_Plugin', 'activate' ) );

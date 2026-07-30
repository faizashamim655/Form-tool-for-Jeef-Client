<?php
/**
 * Plugin Name: Buckhead Accident Intake Form Pro
 * Plugin URI:  https://buckheadlawfirm.com
 * Description: Premium multi-step accident intake form for Buckhead Law Firm.
 * Version:     1.0.0
 * Author:      Expert WordPress Developer
 * Text Domain: buckhead-accident-intake-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'BHG_INTAKE_VERSION', '1.0.0' );
define( 'BHG_INTAKE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BHG_INTAKE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Load classes.
require_once BHG_INTAKE_PLUGIN_DIR . 'includes/class-plugin.php';

/**
 * The main function responsible for returning the one true Plugin Instance
 * to guarantee that only one instance is loaded or can be loaded.
 */
function bhg_accident_intake_pro() {
    return BHG_Accident_Intake_Pro_Plugin::get_instance();
}

// Global for backwards compatibility.
$GLOBALS['bhg_accident_intake_pro'] = bhg_accident_intake_pro();

// Activation and Deactivation hooks.
register_activation_hook( __FILE__, array( 'BHG_Accident_Intake_Pro_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'BHG_Accident_Intake_Pro_Plugin', 'deactivate' ) );

<?php
/**
 * Plugin Name: Slots Pages
 * Description: Manage and display slot pages (CPT + Blocks).
 * Version: 0.1.0
 * Author: Stefan Papic
 * Text Domain: slots-pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WRSP_VERSION', '0.1.0' );
define( 'WRSP_PATH', plugin_dir_path( __FILE__ ) );
define( 'WRSP_URL', plugin_dir_url( __FILE__ ) );

require_once WRSP_PATH . 'includes/class-plugin.php';

function wrsp_boot() {
	return \WRSP\Plugin::instance();
}
wrsp_boot();
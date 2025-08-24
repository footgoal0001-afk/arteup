<?php
/*
 * Plugin name: Grimlock for Slider Revolution
 * Plugin URI:  http://www.octopix.be
 * Description: Provides a new Customizer panel to replace the Front Page Custom Header by a Slider Revolution shortcode.
 * Author:      Themosaurus
 * Author URI:  http://www.themosaurus.com
 * Version:     1.0.1
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: grimlock-revslider
 * Domain Path: /languages
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRIMLOCK_REVSLIDER_VERSION',         '1.0.1' );
define( 'GRIMLOCK_REVSLIDER_PLUGIN_FILE',     __FILE__ );
define( 'GRIMLOCK_REVSLIDER_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'GRIMLOCK_REVSLIDER_PLUGIN_DIR_URL',  plugin_dir_url( __FILE__ ) );

// Initialize update checker.
require 'libs/plugin-update-checker/plugin-update-checker.php';
Puc_v4_Factory::buildUpdateChecker(
	'http://files.themosaurus.com/grimlock-revslider/version.json',
	__FILE__,
	'grimlock-revslider'
);

/**
 * Load plugin.
 */
function grimlock_revslider_loaded() {
	require_once 'inc/class-grimlock-revslider.php';

	global $grimlock_revslider;
	$grimlock_revslider = new Grimlock_RevSlider();

	do_action( 'grimlock_revslider_loaded' );
}
add_action( 'grimlock_loaded', 'grimlock_revslider_loaded' );
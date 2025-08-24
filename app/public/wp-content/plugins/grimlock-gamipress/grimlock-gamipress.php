<?php
/**
 * Plugin name: Grimlock for GamiPress
 * Plugin URI:  http://www.themosaurus.com
 * Description: Adds integration features for Grimlock and GamiPress.
 * Author:      Themosaurus
 * Author URI:  http://www.themosaurus.com
 * Version:     1.0.5
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: grimlock-gamipress
 * Domain Path: /languages
 *
 * @package grimlock-gamipress
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRIMLOCK_GAMIPRESS_VERSION',         '1.0.5'  );
define( 'GRIMLOCK_GAMIPRESS_PLUGIN_FILE',     __FILE__ );
define( 'GRIMLOCK_GAMIPRESS_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'GRIMLOCK_GAMIPRESS_PLUGIN_DIR_URL',  plugin_dir_url( __FILE__ ) );


// Initialize update checker.
require 'libs/plugin-update-checker/plugin-update-checker.php';
Puc_v4_Factory::buildUpdateChecker(
	'http://files.themosaurus.com/grimlock-gamipress/version.json',
	__FILE__,
	'grimlock-gamipress'
);

/**
 * Load plugin.
 */
function grimlock_gamipress_loaded() {
	if ( class_exists( 'GamiPress' ) ) {
		require_once 'inc/class-grimlock-gamipress.php';

		global $grimlock_gamipress;
		$grimlock_gamipress = new Grimlock_GamiPress();

		do_action( 'grimlock_gamipress_loaded' );
	}
}
add_action( 'grimlock_loaded', 'grimlock_gamipress_loaded' );

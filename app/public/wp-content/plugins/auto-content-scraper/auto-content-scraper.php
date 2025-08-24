<?php
/**
 * Plugin Name: Auto Content Scraper
 * Plugin URI:  https://example.com/
 * Description: A plugin to automatically scrape content.
 * Version:     1.0
 * Author:      Your Name
 * Author URI:  https://example.com/
 * License:     GPL2
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'ACS_PLUGIN_FILE', __FILE__ );

require_once plugin_dir_path( __FILE__ ) . 'src/class-cpt-setup.php';
require_once plugin_dir_path( __FILE__ ) . 'src/class-metabox-setup.php';
require_once plugin_dir_path( __FILE__ ) . 'src/class-settings-page.php';
require_once plugin_dir_path( __FILE__ ) . 'src/class-processor.php';
require_once plugin_dir_path( __FILE__ ) . 'src/class-cron-setup.php';


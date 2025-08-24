<?php
/*
 * Plugin Name: WPAuto
 * Plugin URI: https://aipublish.com
 * Description: Generate SEO Friendly Meta title, descriptions, tags, keywords using OpenAI ChatGPT or 300+ AI Models using OpenRouter.
 * Version: 1.3.3
 * Author: AI Publish
 * Author URI: https://aipublish.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: wpauto
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

define( 'WPAUTO_BILLIONAIRE', true );

// Check pro status 
$pro_stat = get_option( 'wpauto_pro_status' );
if( ( !empty( $pro_stat ) && $pro_stat == 'activated' ) || ( is_admin() && isset( $_GET['action'] ) && $_GET['action'] == 'activate' && isset( $_GET['plugin'] ) && $_GET['plugin'] == 'wpauto-pro' ) ) return;

define( 'WPAUTO_FILE', __FILE__ );
define( 'WPAUTO_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPAUTO_URL', plugin_dir_url( __FILE__ ) );
define( 'WPAUTO_BASENAME', plugin_basename( __FILE__ ) );
define( 'WPAUTO_PRO_LINK', 'https://aipublish.com' );

if( ! class_exists('PM_WPAuto') ) {
	
	class PM_WPAuto {

		public static $instance = null;
			
		public static $version = '5.2.4';
		
		public function __construct() {
			
			// Activation hook
			register_activation_hook( __FILE__, array( $this, 'wpauto_activation' ) );
			
			// cron register deactivation 
			register_deactivation_hook( WPAUTO_FILE, [ $this, 'wpauto_clear_scheduled_event' ] );
			
			// Init action
			add_action( 'admin_init', array( $this, 'wpauto_activation_redirect' ) );
								
			// init plugin process
			$this->init();
			
			// seo plugin
			$this->seo_plugin();
			
			// other plugin supports
			$this->supports();
							
		}
		
		public function init() {
				
			// init wpauto functions
			require_once WPAUTO_DIR . "wpauto-init.php";
			
			// ajax functions
			require_once WPAUTO_DIR . "inc/wpauto-ajax.php";
			
		}
		
		public function seo_plugin() {
			
			// seo connectivity
			require_once WPAUTO_DIR . "autoseo.php";
			
		}
		
		public function wpauto_activation() {
			
			// activation redirect
			add_option( 'wpauto_activation_redirect', true );
			
		}
				
		public function supports() {
			
			// woo supports
			if( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
				//require_once WPAUTO_DIR . "inc/elements/class.woo-supports.php";
			}
			
		}
		
		public function wpauto_activation_redirect() {
			// Make sure it's the correct user
			if ( get_option( 'wpauto_activation_redirect', false ) ) {
				// Make sure we don't redirect again after this one
				delete_option( 'wpauto_activation_redirect' );
				wp_safe_redirect( admin_url( 'admin.php?page=wpauto' ) );
				exit;
			}
		}
		
		public function wpauto_clear_scheduled_event() {
			
			$seo_timestamp = wp_next_scheduled('wpauto_seo_hook');
			if ($seo_timestamp) {
				wp_unschedule_event($seo_timestamp, 'wpauto_seo_hook');
			}
			
		}
		
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}
		
	} PM_WPAuto::instance();
	
}
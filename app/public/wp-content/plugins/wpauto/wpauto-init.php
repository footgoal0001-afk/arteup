<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_Init {

	public static $instance = null;
	
	public static $wpauto_options = null;
		
	public function __construct() {
		
		// Set plugin options
		$wpauto_options = get_option( 'wpauto_options' );
		// set default option values
		if( empty( $wpauto_options ) ) {
			$wpauto_options = $this->set_default_values();
		}
		self::$wpauto_options = !empty( $wpauto_options ) ? $wpauto_options : array();
		
		// Admin menu
		$this->wpauto_admin_menu();
		
		add_filter( 'plugin_row_meta', [ $this, 'wpauto_add_plugin_row_meta' ], 10, 2 );
		
	}
	
	public function wpauto_add_plugin_row_meta( $links, $file ) {
		
		// Target only your plugin
		if( $file === WPAUTO_BASENAME ) {
			$custom_links = array(
				'<a href="https://aipublish.com/" target="_blank">' . esc_html__('Support', 'wpauto' ) . '</a>',
				'<a href="https://aipublish.com/" target="_blank" class="wpauto-row-meta-pro-link"><i class="aip-custom-pro"></i>' . esc_html__( 'Get Pro', 'wpauto' ) . '</a>',
			);

			// Append custom links to the existing ones
			$links = array_merge($links, $custom_links);
		}
		
		return $links;
		
	}
					
	public function wpauto_admin_menu() {
		require_once WPAUTO_DIR . "admin/class.admin-menu.php";
	}
	
	public function set_default_values() {
		
		$options = '{"openai_api":"","pixabay_api":"","pexels_api":"","ls_email":"","ls_api":"","amazon_aff_id":"","cron_pause":"","openrouter_api":"","ms_trans_key":"","ms_trans_region":"global","deepl_trans_key":"","deepl_free_api":"","spinner":"live-spinner","sr_email":"","sr_password":"","sr_quality":"medium","wordai_email":"","wordai_password":"","wordai_uniqueness":"1","cron_external":"","openrouter_model":"qwen\/qwen-vl-plus:free","openai_model":"gpt-4o-mini"}';
		update_option( 'wpauto_options', json_decode( $options, true ) );
		
		return $options;
		
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_Init::instance();
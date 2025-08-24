<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_AJAX {

	public static $instance = null;
			
	public function __construct() {
		
		// bulk campaigns export
		add_action( 'wp_ajax_wpauto_bulk_export', [ $this, 'bulk_export' ] );
		
		add_action( 'wp_ajax_wpauto_save_settings', [ $this, 'save_settings' ] );
		
		add_action( 'wp_ajax_wpauto_seo_save_options', [ $this, 'save_seo_settings' ] );
						
	}
	
			
	public function save_settings() {
		
		$options = isset( $_POST['wpauto_options'] ) ? map_deep( $_POST['wpauto_options'], 'sanitize_text_field' ) : '';
		
		if( !empty( $options ) ) {
			$wpauto_options = get_option( 'wpauto_options' );
			$wpauto_options = !empty( $wpauto_options ) ? $wpauto_options : array();
			foreach( $options as $key => $value ) {
				$wpauto_options[$key] = $value;
			}
			update_option( 'wpauto_options', $wpauto_options );
		}
		
		if( !isset( $_GET['wpauto_cron'] ) ) wp_send_json( [ 'status' => 'success', 'response' => 'done' ] );
		
	}
	
	public function save_seo_settings() {
		
		$nonce = $_POST['wpauto_seo_options_nonce'];
		if( !wp_verify_nonce( $nonce, 'wpauto-seo-save-options&^%$$#@@$' ) ) wp_die();
		
		$options = isset( $_POST['wpauto_seo_options'] ) ? map_deep( $_POST['wpauto_seo_options'], 'sanitize_text_field' ) : '';
		
		if( !empty( $options ) ) {
			$wpauto_seo_options = get_option( 'wpauto_seo_options' );
			$wpauto_seo_options = !empty( $wpauto_seo_options ) ? $wpauto_seo_options : array();
			foreach( $options as $key => $value ) {
				$wpauto_seo_options[$key] = $value;
			}
			update_option( 'wpauto_seo_options', $wpauto_seo_options );
		}
		
		if( !isset( $_GET['wpauto_cron'] ) ) wp_send_json( [ 'status' => 'success', 'response' => 'done' ] );
		
	}
		
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_AJAX::instance();
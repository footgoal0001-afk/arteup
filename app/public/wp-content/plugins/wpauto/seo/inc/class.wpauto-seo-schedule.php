<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Schedule {

	public static $instance = null;
	
	public function __construct() {
		
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		if( isset( $options['plugin_name'] ) && $options['plugin_name'] != 'none' ) {
			if( isset( $options['cron_external'] ) && $options['cron_external'] ) {
				add_action( 'parse_request', array( $this, 'wpauto_seo_parse_request' ) );
			} else {
				
				// custom cron schedule
				add_filter( 'cron_schedules', [ $this, 'wpauto_custom_cron_schedules' ] );
				
				// schedule cron
				add_action( 'init', [ $this, 'wpauto_schedule_cron_event' ], 20 );
				
				// cron call
				add_action( 'wpauto_seo_hook', [ $this, 'wpauto_seo_cron_call' ] );	
				
				//add_action( 'init', [ $this, 'wpauto_seo_initiate_cron' ] );
			}
		}
		
	}
	
	public function wpauto_custom_cron_schedules( $schedules ) {
		
		if (!isset($schedules['wpauto_seo_every_minute'])) {
			$schedules['wpauto_seo_every_minute'] = array(
				'interval' => 60, // 1 minute
				'display'  => __('Every 1 Minute', 'wpauto')
			);
		}
		return $schedules;
		
	}
	
	public function wpauto_schedule_cron_event() {
		
		// custom cron schedule
		add_filter( 'cron_schedules', [ $this, 'wpauto_custom_cron_schedules' ] );
		
		if( !wp_next_scheduled( 'wpauto_seo_hook' ) ) {
			wp_schedule_event( time(), 'wpauto_seo_every_minute', 'wpauto_seo_hook' );
		}
				
	}
	
	public function wpauto_seo_parse_request( $wp ) {

		if( isset( $_GET['wpauto_seo_cron'] ) && $_GET['wpauto_seo_cron'] == 'external' ) {
			require_once WPAUTO_DIR . "inc/class.external-cron.php";
		}
		
	}
		
	public function wpauto_seo_cron_call() {
		
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-schedule-process.php";
		wpauto_seo_schedule_process()->check_all_posts();
		
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_SEO_Schedule::instance();
<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Init {

	public static $instance = null;
	
	public static $wpauto_seo_options = null;
	
	public static $meta_title = '';
		
	public function __construct() {
		
		// Set plugin options
		$wpauto_seo_options = get_option( 'wpauto_seo_options' );
		self::$wpauto_seo_options = !empty( $wpauto_seo_options ) ? $wpauto_seo_options : array();
		
		// Admin menu
		$this->wpauto_seo_admin_menu();
		
		// Save options
		add_action( 'init', [ $this, 'save_option_values' ] );
				
		if( isset( $wpauto_seo_options['enable_wpauto_seo'] ) && $wpauto_seo_options['enable_wpauto_seo'] == 1 ) {
		
			// Initate plugin process
			add_action( 'init', [ $this, 'wpauto_seo_initiate' ] );
			
			// Cron initiate
			$this->init_cron();
			
		}
		
	}
	
	public function after_save( $options ) {
		
		// Squirrly SEO Check
		if( isset( $options['plugin_name'] ) && $options['plugin_name'] == 'squirrly-seo' ) {
			$sq_options = get_option( 'sq_options' );
			if( $sq_options ) {
				$sq_options = json_decode( $sq_options, true );
				if( isset( $sq_options['sq_auto_metas'] ) ) {
					$sq_options['sq_auto_metas'] = "1";					
				}
				if( !isset( $sq_options['sq_message'] ) ) {
					$sq_options['sq_message'] = false;
				}
				update_option( 'sq_options', json_encode( $sq_options ) );
			}
		}
		
	}	
	
	public function save_option_values() {
		
		// check wpauto seo options save request
		$nonce = isset( $_REQUEST['wpauto_seo_options_nonce'] ) ? sanitize_text_field( $_REQUEST['wpauto_seo_options_nonce'] ) : '';
		
		if( wp_verify_nonce( $nonce, 'wpauto-seo-save-options&^%$$#@@$' ) ) { 
			if( isset( $_POST['wpauto_seo_options'] ) ) {
				$options = map_deep( $_POST['wpauto_seo_options'], 'sanitize_text_field' );
				update_option( 'wpauto_seo_options', $options );
				self::$wpauto_seo_options = get_option( 'wpauto_seo_options' );
				
				// afetr save
				$this->after_save( self::$wpauto_seo_options );
			}
		}
		
	}
	
	public static function get_option( $key ) {
		$wpauto_seo_options = self::$wpauto_seo_options;
		if( isset( $wpauto_seo_options[$key] ) ) return $wpauto_seo_options[$key];
		return '';
	}
	
	public function wpauto_seo_initiate() {
		
		// Ajax
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-ajax.php";
		
		// Call meta box
		require_once WPAUTO_SEO_DIR . "admin/meta/class.wpauto-meta.php";
							
	}
		
	public function wpauto_seo_admin_menu() {
		require_once WPAUTO_SEO_DIR . "admin/class.admin-menu.php";
	}
	
	public static function get_supported_plugins() {
		return [
			'none'	=> esc_html__( 'Not yet selected', 'wpauto' ),
			'yoast'	=> esc_html__( 'Yoast', 'wpauto' ),
			'rm'	=> esc_html__( 'Rank Math', 'wpauto' ),
			'aoseo'	=> esc_html__( 'All in One SEO', 'wpauto' ),
			'seopress'	=> esc_html__( 'SEO Press', 'wpauto' ),
			'seoframework' => esc_html__( 'The SEO Framework', 'wpauto' ),
			'squirrly-seo' => esc_html__( 'Squirrly SEO', 'wpauto' ),
			'seo-simple-pack' => esc_html__( 'SEO Simple Pack', 'wpauto' ),
			'simple-seo' => esc_html__( 'Simple SEO', 'wpauto' ),
			'wp-meta-seo' => esc_html__( 'WP Meta SEO', 'wpauto' ),
			'slim-seo' => esc_html__( 'Slim SEO', 'wpauto' ),
			'smartcrawl-seo' => esc_html__( 'SmartCrawl SEO', 'wpauto' ),
		];
	}
	
	public static function get_plugins_meta_fields() {
		$fields = [
			'yoast'	=> [ 'title' => '_yoast_wpseo_title', 'description' => '_yoast_wpseo_metadesc', 'focus' => '_yoast_wpseo_focuskw' ],
			'rm'	=> [ 'title' => 'rank_math_title', 'description' => 'rank_math_description', 'focus' => 'rank_math_focus_keyword' ],
			'aoseo'	=> [ 'title' => '_aioseo_title', 'description' => '_aioseo_description', 'focus' => '_aioseo_keywords' ],
			'seopress'	=> [ 'title' => '_seopress_titles_title', 'description' => '_seopress_titles_desc', 'focus' => '_seopress_analysis_target_kw' ],
			'seoframework'	=> [ 'title' => '_genesis_title', 'description' => '_genesis_description' ],
			'seo-simple-pack' => [ 'title' => 'ssp_meta_title', 'description' => 'ssp_meta_description', 'focus' => 'ssp_meta_keyword' ],
			'simple-seo' => [ 'title' => 'sseo_meta_title', 'description' => 'sseo_meta_description', 'focus' => 'sseo_meta_keywords' ],
			'wp-meta-seo' => [ 'title' => '_metaseo_metatitle', 'description' => '_metaseo_metadesc', 'focus' => '_metaseo_metaspecific_keywords' ],
			'smartcrawl-seo' => [ 'title' => '_wds_title', 'description' => '_wds_metadesc', 'focus' => '_wds_focus-keywords' ],
		];
		
		return $fields;
	}
			
	public function init_cron() {
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-schedule.php";
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_SEO_Init::instance();
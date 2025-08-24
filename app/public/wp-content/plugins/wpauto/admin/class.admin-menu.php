<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_Admin_Menu {

	public static $instance = null;
		
	public function __construct() {
		
		// Admin Menu Page
		add_action( 'admin_menu', array( $this, 'wpauto_add_menu_page' ), 10 );
		
		add_action( 'admin_enqueue_scripts', array( $this, 'wpauto_admin_scripts' ) );

		$this->admin_footer();
		
	}
	
	public static function wpauto_admin_scripts( $hook ) {
		
		global $post;	
		
		
		$wpauto_pages = [
			'wpauto',
			'wpauto_all_campaigns',			
			'wpauto_settings',
			'wpauto_license',
			'wpauto_log',
			'wpauto_seo',
			'wpauto-seo-table',
			'wpauto-seo-log',
		];
		
		if( isset( $_GET['page'] ) && in_array( $_GET['page'], $wpauto_pages ) ) {			
			// Google Font
			wp_enqueue_style( 'wpauto-google-font', esc_url( 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap' ), array(), '1.9.1', 'all' );	
		}
		
		$current_screen = get_current_screen(); //print_r( $current_screen );

		if( $current_screen->id == 'wpauto' || $current_screen->id == 'wpauto_page_wpauto_seo' || $current_screen->id == 'wpauto_page_wpauto_settings' || $current_screen->id == 'wpauto_page_wpauto-seo-table' || $current_screen->id == 'wpauto_page_wpauto-seo-log' || $current_screen->id == 'toplevel_page_wpauto' || $current_screen->id == 'wpauto_page_wpauto_settings' ){			
			
			if( $current_screen->id == 'toplevel_page_wpauto' ) {
				
				wp_enqueue_script( 'chart', WPAUTO_URL . 'admin/assets/js/chart.js', array( 'jquery' ), '4.3.0', true );
				wp_enqueue_script( 'wpauto-dashboard', WPAUTO_URL . 'admin/assets/js/wpauto-dashboard.js', array( 'jquery' ), '1.0', true );	

				$chart_data = [
					[ 'x' => '11/02', 'y' => 50 ],
					[ 'x' => '12/02', 'y' => 34 ],
					[ 'x' => '13/02', 'y' => 67 ],
					[ 'x' => '14/02', 'y' => 45 ],
					[ 'x' => '15/02', 'y' => 53 ],
					[ 'x' => '16/02', 'y' => 44 ]
				];
				$wpauto_args = array(
					"chart_data" => json_encode( $chart_data )
				);
				wp_localize_script( 'wpauto-dashboard', 'wpauto_chart_obj', $wpauto_args );				
			}			

			if( $current_screen->id == 'wpauto_page_wpauto_settings' ) {
				wp_enqueue_script( 'wpauto-dashboard', WPAUTO_URL . 'admin/plugin-options/assets/js/plugin-settings.js', array( 'jquery' ), '1.0', true );
			}
			
		}
		
		wp_enqueue_style( 'wpauto-dark-admin', WPAUTO_URL . 'admin/assets/css/wpauto-dark-admin.css', array(), PM_WPAuto::$version, 'all' );
		wp_enqueue_style( 'jquery-confirm', WPAUTO_URL . 'admin/assets/css/jquery-confirm.css', array(), '3.3.4', 'all' );
		wp_enqueue_script( 'jquery-confirm', WPAUTO_URL . 'admin/assets/js/jquery-confirm.js', array( 'jquery', 'jquery-ui-core' ), '3.3.4', true );
		wp_enqueue_script( 'wpauto-general', WPAUTO_URL . 'admin/assets/js/wpauto-general.js', array( 'jquery', 'jquery-ui-core' ), '1.0', true );
		wp_enqueue_style( 'wpauto-font', WPAUTO_URL . 'admin/assets/css/wpauto-font.css', array(), '1.0', 'all' );
		
		wp_enqueue_style( 'wpauto-dashboard', WPAUTO_URL . 'admin/assets/css/admin-styles.css', array(), '1.0', 'all' );
		
		$wpauto_gen_args = array(
			'nonce' => wp_create_nonce( 'wpauto(*&$B#@&*' ),
			'assets' => WPAUTO_URL . 'admin/assets/'
		);
		wp_localize_script( 'wpauto-general', 'aip_gen_obj', $wpauto_gen_args );		
		
		
	}
	
	public function wpauto_add_menu_page() {
		
		// Main menu
		add_menu_page(
			esc_html__( 'WPAuto', 'wpauto' ),
			esc_html__( 'WPAuto', 'wpauto' ),			
			'administrator',
			'wpauto',
			null, //array( $this, 'wpauto_campaign' ),
			'dashicons-admin-page',
			75.56
		);
		
		// Submenu - WPAuto Home
		add_submenu_page(
			'wpauto',
			esc_html__( 'Dashboard', 'wpauto' ),
			esc_html__( 'Dashboard', 'wpauto' ),
			'administrator',
			'wpauto',
			array( $this, 'wpauto_campaign' ),//'post-new.php?post_type=wpauto'
		);
				
		// Submenu - WPAuto Home
		add_submenu_page(
			'wpauto',
			esc_html__( 'All Campaigns', 'wpauto' ),
			esc_html__( 'All Campaigns', 'wpauto' ),
			'administrator',
			//'edit.php?post_type=wpauto'			
			'wpauto_all_campaigns',
			array( $this, 'wpauto_all_campaigns' ),
		);
						
		//global $submenu; unset( $submenu['wpauto'][0] );
		
		// Submenu - SEO
		add_submenu_page(
			'wpauto',
			esc_html__( 'SEO', 'wpauto' ),
			esc_html__( 'SEO', 'wpauto' ),
			'administrator',
			'wpauto_seo',
			array( $this, 'wpauto_seo_page' )
		);
		
		// Submenu - Settings
		add_submenu_page(
			'wpauto',
			esc_html__( 'Settings', 'wpauto' ),
			esc_html__( 'Settings', 'wpauto' ),
			'administrator',
			'wpauto_settings',
			array( $this, 'wpauto_settings_page' )
		);
		
		// Submenu - Table
		add_submenu_page(
			'wpauto',
			esc_html__( 'SEO Table', 'wpauto' ),
			esc_html__( 'SEO Table', 'wpauto' ),
			'administrator',
			'wpauto-seo-table',
			array( $this, 'wpauto_seo_table_page' )
		);
		
		// Submenu - Log
		add_submenu_page(
			'wpauto',
			esc_html__( 'SEO Logs', 'wpauto' ),
			esc_html__( 'SEO Logs', 'wpauto' ),
			'administrator',
			'wpauto-seo-log',
			array( $this, 'wpauto_seo_log_page' )
		);
		
		global $submenu;		
		$submenu['wpauto'][] = array( 'Upgrade to Pro', 'administrator', WPAUTO_PRO_LINK );
				
	}
	
	public function wpauto_seo_table_page() {
		require_once WPAUTO_SEO_DIR ."admin/pages/table.php";
	}
	
	public function wpauto_seo_log_page() {
		require_once WPAUTO_SEO_DIR ."admin/pages/log.php";
	}	
	
	public function wpauto_settings_page() {
		require_once WPAUTO_DIR . "admin/pages/settings.php";
	}
	
	public function wpauto_seo_page() {
		require_once WPAUTO_DIR . "admin/pages/seo.php";
	}
	
	public function wpauto_campaign() {
		require_once WPAUTO_DIR . "admin/pages/dashboard.php";
	}
	
	public function wpauto_all_campaigns() {		
		require_once WPAUTO_DIR . "admin/pages/all-campaigns.php";
	}
	
	public function admin_footer() {
		require_once WPAUTO_DIR . "admin/parts/admin-footer.php";
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_Admin_Menu::instance();
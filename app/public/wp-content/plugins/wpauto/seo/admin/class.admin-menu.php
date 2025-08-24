<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Admin_Menu {

	public static $instance = null;
		
	public function __construct() {
						
		add_action( 'admin_enqueue_scripts', array( $this, 'wpauto_seo_admin_scripts' ) );	
		
	}
	
	public static function wpauto_seo_admin_scripts( $hook ) {
		
		global $post;	
		
		wp_register_style( 'wpauto-seo-dashboard', WPAUTO_SEO_URL . 'admin/assets/css/admin-dashboard.css', array(), '1.0', 'all' );
		
		if( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto' ){
			wp_enqueue_style( 'wpauto-seo-dashboard' );
		}
		
		if( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto_seo' ){
			
			wp_enqueue_style( 'wpauto-dark-admin', WPAUTO_URL . 'admin/assets/css/wpauto-dark-admin.css', array(), PM_WPAuto::$version, 'all' );
			wp_enqueue_style( 'wpauto-seo-dashboard' );
			wp_enqueue_style( 'select2', WPAUTO_SEO_URL . 'admin/plugin-options/assets/css/select2.min.css', array(), '4.1.0', 'all' );
			wp_enqueue_script( 'select2', WPAUTO_SEO_URL . 'admin/plugin-options/assets/js/select2.full.min.js', array( 'jquery' ), '4.1.0' );
			wp_enqueue_media();
			wp_enqueue_style( 'wpauto-seo-plugin-options', WPAUTO_SEO_URL . 'admin/plugin-options/assets/css/theme-options.css', array(), '1.0', 'all' );
			wp_enqueue_style( 'wp-color-picker');
			wp_enqueue_script( 'wp-color-picker-alpha', WPAUTO_SEO_URL . 'admin/plugin-options/assets/js/wp-color-picker-alpha.min.js', array( 'jquery', 'wp-color-picker' ), '3.0.0' );
			wp_enqueue_script( 'wpauto-seo-plugin-options', WPAUTO_SEO_URL . 'admin/plugin-options/assets/js/theme-options.js', array( 'jquery' ), '1.0', true );

						
			$wpauto_seo_args = array(
				"strings" => array(
					"save_btn_txt" => "Save Settings"
				)
			);
			wp_localize_script( 'wpauto-seo-plugin-options', 'wpauto_seo_obj', $wpauto_seo_args );
			
		}
		
		if( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto-seo-table' ){
			wp_enqueue_style( 'wpauto-dark-admin', WPAUTO_URL . 'admin/assets/css/wpauto-dark-admin.css', array(), PM_WPAuto::$version, 'all' );
			wp_enqueue_script( 'wpauto-seo-table', WPAUTO_SEO_URL . 'admin/assets/js/admin-table.js', array( 'jquery' ), '1.0' );
		}
		
		if( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto-seo-log' ){
			wp_enqueue_style( 'wpauto-dark-admin', WPAUTO_URL . 'admin/assets/css/wpauto-dark-admin.css', array(), PM_WPAuto::$version, 'all' );
		}
		
		wp_enqueue_style( 'wpauto-seo-admin', WPAUTO_SEO_URL . 'admin/assets/css/admin-styles.css', array(), '1.0', 'all' );		
		
	}
		
	public static function pagination( $args = array(), $max = '' ) {
    
		$defaults = array(
			'range'           => 4,
			'custom_query'    => false,
			'first_string' => '&laquo;',
			'previous_string' => '&lsaquo;',
			'next_string'     => '&rsaquo;',
			'last_string'     => '&raquo;'
		);
		
		$args = wp_parse_args( 
			$args, 
			apply_filters( 'wpautoseo_wp_bootstrap_pagination_defaults', $defaults )
		);
		
		$args['range'] = (int) $args['range'] - 1;
		if ( !$args['custom_query'] ){
			$args['custom_query'] = $GLOBALS['wp_query'];
		}
		$count = (int) $args['custom_query']->max_num_pages;
		$count = absint( $count ) ? absint( $count ) : (int) $max;
		
		$page = isset( $_POST['wpautoseo_table_post_type_page'] ) && !empty( $_POST['wpautoseo_table_post_type_page'] ) ? $_POST['wpautoseo_table_post_type_page'] : 1;
		/*if( get_query_var('paged') ){
			$page = intval( get_query_var('paged') );
		}elseif( get_query_var('page') ){
			$page = intval( get_query_var('page') );
		}*/
		
		$ceil  = ceil( $args['range'] / 2 );
		
		if ( $count <= 1 )
			return FALSE;
		
		if ( !$page )
			$page = 1;
		
		if ( $count > $args['range'] ) {
			if ( $page <= $args['range'] ) {
				$min = 1;
				$max = $args['range'] + 1;
			} elseif ( $page >= ($count - $ceil) ) {
				$min = $count - $args['range'];
				$max = $count;
			} elseif ( $page >= $args['range'] && $page < ($count - $ceil) ) {
				$min = $page - $ceil;
				$max = $page + $ceil;
			}
		} else {
			$min = 1;
			$max = $count;
		}
		
		echo '<div class="wpauto-seo-pagination-wrap"><ul class="inc-nav pagination">';
		
		$previous = intval($page) - 1;
		$previous = esc_attr( get_pagenum_link($previous) );
		
		// For theme check
		$t_next_post_link = get_next_posts_link();
		$t_prev_post_link = get_previous_posts_link();
		
		$firstpage = esc_attr( get_pagenum_link(1) );
		if ( $firstpage && (1 != $page) && isset( $args['first_string'] ) && $args['first_string'] != '' )
			echo '<li class="inc-nav-item previous"><a href="' . esc_url( $firstpage ) . '" title="' . esc_attr__( 'First', 'wpauto') . '" data-page="1">' . esc_html( $args['first_string'] ) . '</a></li>';
		if ( $previous && (1 != $page) )
			echo '<li class="inc-nav-item"><a href="' . esc_url( $previous ) . '" title="' . esc_attr__( 'previous', 'wpauto') . '" data-page="'. esc_attr( $page ) .'">' . esc_html( $args['previous_string'] ) . '</a></li>';
		
		if ( !empty($min) && !empty($max) ) {
			for( $i = $min; $i <= $max; $i++ ) {
				if ($page == $i) {
					echo '<li class="inc-nav-item active"><span class="active">' . esc_html( str_pad( (int)$i, 2, '0', STR_PAD_LEFT ) ) . '</span></li>';
				} else {
					echo sprintf( '<li class="inc-nav-item"><a href="%s" data-page="'. esc_attr( $i ) .'">%002d</a></li>', esc_attr( get_pagenum_link($i) ), esc_attr( $i ) );
				}
			}
		}
		
		$next = $next_i = intval($page) + 1;
		$next = esc_attr( get_pagenum_link($next) );
		if ($next && ($count != $page) )
			echo '<li class="inc-nav-item"><a href="' . esc_url( $next ) . '" class="next-page" title="' . esc_attr__( 'next', 'wpauto') . '" data-page="'. esc_attr( $next_i ) .'">' . esc_html( $args['next_string'] ) . '</a></li>';
		
		$lastpage = esc_attr( get_pagenum_link($count) );
		if ( ($count != $page) && $lastpage && isset( $args['last_string'] ) && $args['last_string'] != '' ) {
			echo '<li class="inc-nav-item next"><a href="' . esc_url( $lastpage ) . '" title="' . esc_attr__( 'Last', 'wpauto') . '" data-page="'. esc_attr( $count ) .'">' . esc_html( $args['last_string'] ) . '</a></li>';
		}
		
		echo '</ul></div>';
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} WPAuto_SEO_Admin_Menu::instance();
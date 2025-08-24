<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Site_Data {

	public static $instance = null;
			
	public function __construct() {}
	
	public function set_post_process_counts( $post_type ) {
		
		$pt_exists = post_type_exists( $post_type );
		if( $pt_exists ) {
			$site_data = get_option( 'wpauto_seo_site_data' );
			$count_pt = wp_count_posts($post_type);
			$pt_processed = $this->get_seo_update_count($post_type);
			if( !empty( $site_data ) ) {
				$site_data[$post_type] = [ 'processed' => $pt_processed, 'total' => $count_pt->publish ];
				update_option( 'wpauto_seo_site_data', $site_data );
			}
		}
		
	}
	
	public function get_seo_update_count( $post_type ) {
		
		$args = array(
			'post_type'			=> $post_type,
			'posts_per_page'	=> -1,
			'meta_query' => array(
				'relation' => 'OR',
				array(
					'key'		=> 'wpauto_seo_data',
					'value'		=> '',
					'compare'	=> '!='
				)
			)
		);
		$query = new WP_Query( $args );
		$n = $query->found_posts;
		
		return absint( $n );
		
	}
		
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
}

function wpauto_seo_site_data() {
	return WPAuto_SEO_Site_Data::instance();
}
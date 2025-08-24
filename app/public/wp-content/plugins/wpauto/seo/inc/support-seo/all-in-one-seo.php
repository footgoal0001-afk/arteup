<?php

/*
 * All in One SEO Plugin Support Class
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_AIO_SEO {

	public static $instance = null;
	
	public $title_stat = 0;
	
	public $description_stat = 0;
	
	public $keywords_stat = 0;
	
	public $keyphrases = null;
	
	public $seo_data = null;
	
	public function __construct() {}

	public function check_seo_data( $id ) {
		
		$seo_data = [];
		
		global $wpdb;
		$result = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM ". $wpdb->prefix ."aioseo_posts WHERE post_id=". absint($id) ));
		if( isset( $result->id ) ) {
			
			if( isset( $result->title ) ) {
				$seo_data['title'] = $result->title;
			} else {
				$seo_data['title'] = '';
			}
			
			if( isset( $result->description ) ) {
				$seo_data['description'] = $result->description;
			} else {
				$seo_data['description'] = '';
			}
			
			$defaults   = [
				'focus'      => [
					'keyphrase' => '',
					'score'     => 0,
					'analysis'  => [
						'keyphraseInTitle' => [
							'score'    => 0,
							'maxScore' => 9,
							'error'    => 1
						]
					]
				],
				'additional' => []
			];
			$keyphrases = !empty( $result->keyphrases ) ? json_decode( $result->keyphrases, true ) : $defaults;	
			$this->keyphrases = $keyphrases;
			$seo_data['keywords'] = '';
			if( !empty( $keyphrases ) && isset( $keyphrases['focus'] ) ) {
				$seo_data['keywords'] =  isset( $keyphrases['focus']['keyphrase'] ) ? $keyphrases['focus']['keyphrase'] : '';
			}

		}
		
		$this->seo_data = $seo_data;
		
	}
	
	public function check_title_status() {
		$seo_data = $this->seo_data;
		
		if( !$seo_data ) {
			$this->title_stat = 1;
			return $this->title_stat;
		}
		
		$override_title = WPAuto_SEO_Init::get_option('override_meta_title');		
		if( $seo_data ) {					
			if( $override_title || ( isset( $seo_data['title'] ) && empty( $seo_data['title'] ) ) ) { 
				$this->title_stat = 1; 
			}
		} elseif( $override_title ) {
			$this->title_stat = 1; 
		}
		
		return $this->title_stat;
	}
	
	public function check_desc_status() {
		$seo_data = $this->seo_data;
		
		if( !$seo_data ) {
			$this->description_stat = 1;
			return $this->description_stat;
		}
		
		$override_desc = WPAuto_SEO_Init::get_option('override_meta_description');	
		if( $seo_data ) {						
			if( $override_desc || ( isset( $seo_data['description'] ) && empty( $seo_data['description'] ) ) ) { 
				$this->description_stat = 1; 
			}
		} elseif( $override_desc ) {
			$this->description_stat = 1; 
		}
		return $this->description_stat;
	}
	
	public function check_keyword_status() {
		$seo_data = $this->seo_data;
		
		if( !$seo_data ) {
			$this->keywords_stat = 1;
			return $this->keywords_stat;
		}
		
		$override_keyword = WPAuto_SEO_Init::get_option('override_meta_keyword');		
		if( $seo_data ) {
			if( $override_keyword || ( isset( $seo_data['keywords'] ) && empty( $seo_data['keywords'] ) ) ) { 
				$this->keywords_stat = 1; 
			}
		} elseif( $override_keyword ) {
			$this->keywords_stat = 1; 
		}
		
		return $this->keywords_stat;
	}
	
	public function get_seo_data() {
		return $this->seo_data;
	}
	
	public function get_title_status() {
		return $this->title_stat;
	}
	
	public function get_desc_status() {
		return $this->description_stat;
	}
	
	public function get_keyword_status() {
		return $this->keywords_stat;
	}
	
	public function get_keyphrases() {
		return $this->keyphrases;
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
}

function wpauto_seo_aio_seo() {
	return WPAuto_SEO_AIO_SEO::instance();
}
<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_API {

	public static $instance = null;
	
	public function __construct() {}
	
	public function get_api_domain() {
		
		return 'wpautoseo';
		
	}
	
	public function get_api_extension( $i ) {
		
		$ext = [ 'com', 'ai', 'org' ];		
		return $ext[$i];
		
	}
	
	public function get_api_domain_1( $i ) {
		
		$keys = [ 'trans', 'pops', 'abs' ];
		return $keys[$i];
		
	}
	
	public function get_api_domain_2( $i ) {
		
		$keys = [ 'labour', 'painter', 'former' ];
		return $keys[$i];
		
	}
	
	public function get_api_fun( $i ) {
		
		$keys = [ 'starter', 'generator', 'cooker', 'license' ];
		return $keys[$i];
		
	}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} 

function wpauto_seo_api() {
	return WPAuto_SEO_API::instance();
}
<?php
/**
 * Cron file process all or single campaign
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// no cache
if ( ! headers_sent() ) {
	header( 'Expires: Wed, 11 Jan 1984 05:00:00 GMT' );
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
}

if( isset( $_GET['wpauto_seo_cron'] ) && $_GET['wpauto_seo_cron'] ) {
	
	echo 'Welcome to WPAuto seo cron job, current system time is:' . esc_html( time() ) .  '...<br>';
	
	require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-schedule-process.php";
	wpauto_seo_schedule_process()->check_all_posts();
	
}

exit;
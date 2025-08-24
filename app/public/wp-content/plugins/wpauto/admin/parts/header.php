<?php 

/*
 * WPAuto Admin Header
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
$active_page = [
	'dashboard' => ( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto' ? 'active' : '' ),
	'all_camp' => ( isset( $_GET['page'] ) && !isset( $_GET['aip_campaign'] ) && $_GET['page'] == 'wpauto_all_campaigns' ? 'active' : '' ),
	'new_camp' => ( isset( $_GET['page'] ) && isset( $_GET['aip_campaign'] ) ? 'active' : '' ),
	'settings' => ( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto_settings' ? 'active' : '' ),
	'seo' => ( isset( $_GET['page'] ) && $_GET['page'] == 'wpauto_seo' ? 'active' : '' ),
];

?>

<div class="wpauto-header-wrap">
	<div class="wpauto-logo">
		<img src="<?php echo esc_url( WPAUTO_URL .'admin/assets/images/wpauto.png' ); ?>" alt="<?php esc_html_e( 'WPAuto', 'wpauto' ); ?>" />
	</div>
	<ul class="wpauto-admin-header">
		<li class="<?php echo esc_attr( $active_page['dashboard'] ); ?>"><a href="<?php echo esc_url( admin_url('/admin.php?page=wpauto') ); ?>"><i class="aip-element-4"></i><?php esc_html_e( 'Dashboard', 'wpauto' ); ?></a></li>
		<li><a href="#" class="wpauto-pro-popup"><i class="aip-document"></i><?php esc_html_e( 'All Campaigns', 'wpauto' ); ?><span class="wpauto-pro-tag">Pro</span></a></li>
		<li><a href="#" class="wpauto-pro-popup"><i class="aip-shop"></i><?php esc_html_e( 'New Campaign', 'wpauto' ); ?><span class="wpauto-pro-tag">Pro</span></a></li>
		<li class="<?php echo esc_attr( $active_page['seo'] ); ?>"><a href="<?php echo esc_url( admin_url('/admin.php?page=wpauto_seo') ); ?>"><i class="aip-status-up"></i><?php esc_html_e( 'SEO', 'wpauto' ); ?></a></li>
		<li class="<?php echo esc_attr( $active_page['settings'] ); ?>"><a href="<?php echo esc_url( admin_url('/admin.php?page=wpauto_settings') ); ?>"><i class="aip-setting-2"></i><?php esc_html_e( 'Settings', 'wpauto' ); ?></a></li>
		<li><a href="<?php echo esc_url( WPAUTO_PRO_LINK ); ?>" class="wpauto-pro-btn wpauto-pro-popup"><i class="aip-crown"></i><?php esc_html_e( 'Get Pro', 'wpauto' ); ?></a></li>		
	</ul>
</div>


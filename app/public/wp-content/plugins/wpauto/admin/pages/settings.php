<?php 

/*
 * WPAuto Settings Page
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once WPAUTO_DIR . "admin/plugin-options/config.php";

?>

<div class="wrap">

	<span class="wpauto-pink-grad-bg"></span>
	<span class="wpauto-blue-grad-bg"></span>

	<h1 class="wpauto-hidden"><?php esc_html_e( 'WPAuto Settings', 'wpauto' ); ?></h1>
	
	<div class="wpauto-main-wrap">
	
	<?php
		/* WPAuto Admin Header  */
		require_once WPAUTO_DIR . "admin/parts/header.php";
	?>
	
	<div class="wpauto-wrap">
		<div class="wpauto-global-settings-wrap fresh"><form class="wpauto-global-settings-form">

		<div class="wpauto-global-settings-inner">
			<?php 
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo wpauto_campaign_settings()->make_global_setting(); 
			?>
		</div>
		<div class="wpauto-submit-wrap"><a href="#" class="wpauto-save-settings wpauto-btn"><?php esc_html_e( 'Save', 'wpauto' ); ?></a><span class="dashicons dashicons-update save-loader"></span> <span class="dashicons dashicons-yes-alt save-done"></span></div></form>

	</div>
	
	</div> <!-- .wpauto-main-wrap -->
	
</div>


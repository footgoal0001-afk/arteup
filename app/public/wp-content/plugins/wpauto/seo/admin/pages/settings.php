<?php 

/*
 * Plugin Options
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
// Framework file connection
require_once WPAUTO_SEO_DIR ."/admin/plugin-options/framework.php";

WPAuto_SEO_Options::$wpauto_seo_options = WPAuto_SEO_Init::$wpauto_seo_options;
 
?>
	
<div class="wrap">

	<h1 class="wpauto-seo-hidden"><?php esc_html_e( 'WPAuto SEO Settings', 'wpauto' ); ?></h1>
	
	<div class="wpauto-seo-wrap-inner">
			
	<div class="wpauto-seo-settings-wrap">
				
		<form id="wpauto-seo-settings-form" method="POST">
					
			<input type="hidden" name="action" value="wpauto_seo_save_options" />
			
			<?php wp_nonce_field( 'wpauto-seo-save-options&^%$$#@@$', 'wpauto_seo_options_nonce' ); ?>
		
			<?php 
				require_once WPAUTO_SEO_DIR ."admin/plugin-options/config.php";				
			?>
			
			<div class="wpauto-seo-admin-content-wrap">
			
				<div class="wpauto-seo-tab">
				
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-general-settings' ); ?>
					
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-gpt-settings' ) ?>
					
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-meta-settings' ) ?>
					
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-translator-settings' ) ?>
					
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-settings' ) ?>
					
					<?php //WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-cron-settings' ) ?>
					
					<input type="submit" class="wpauto-seo-btn wpauto-seo-save-settings" value="<?php esc_html_e( 'Save Settings', 'wpauto' ); ?>" />
					<input type="submit" class="wpauto-seo-btn wpauto-seo-sticky-save-btn wpauto-seo-save-settings" value="<?php esc_html_e( 'Save Settings', 'wpauto' ); ?>" />
										
				</div><!-- .wpauto-seo-tab-contents -->
				
			</div>
			
			
			
		</form>
	</div> <!-- .wpauto-seo-settings-wrap -->
	
	</div> <!-- .wpauto-seo-wrap-inner -->
	
</div> <!-- .wrap -->
<?php 
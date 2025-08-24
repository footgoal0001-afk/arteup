<?php 

/*
 * WPAuto SEO Settings Page
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
// Framework file connection
require_once WPAUTO_SEO_DIR ."/admin/plugin-options/framework.php";
WPAuto_SEO_Options::$wpauto_seo_options = WPAuto_SEO_Init::$wpauto_seo_options;
require_once WPAUTO_SEO_DIR . "admin/plugin-options/config.php";

?>

<div class="wrap">

	<span class="wpauto-pink-grad-bg"></span>
	<span class="wpauto-blue-grad-bg"></span>

	<h1 class="wpauto-hidden"><?php esc_html_e( 'WPAuto SEO Settings', 'wpauto' ); ?></h1>
	
	<div class="wpauto-main-wrap">
	
	<?php
		/* WPAuto Admin Header  */
		require_once WPAUTO_DIR . "admin/parts/header.php";
	?>
	
	<div class="wpauto-wrap">
		<div class="wpauto-seo-settings-wrap fresh">
			<form id="wpauto-seo-settings-form" method="POST">
			
				<input type="hidden" name="action" value="wpauto_seo_save_options" />
				
				<?php wp_nonce_field( 'wpauto-seo-save-options&^%$$#@@$', 'wpauto_seo_options_nonce' ); ?>
				
				<div class="wpauto-seo-admin-content-wrap">
				
					<div class="wpauto-seo-tab">
					
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-general-settings' ); ?>
						
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-gpt-settings' ) ?>
						
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-meta-settings' ) ?>
						
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-other-settings' ) ?>
						
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-translator-settings' ) ?>
						
						<?php WPAuto_SEO_Options::wp_as_put_field( 'wpauto-seo-cron-settings' ) ?>

						<div class="wpauto-seo-sticky-btn">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-table' ) ); ?>" class="wpauto-btn"><?php esc_html_e( 'SEO Table', 'wpauto' ); ?></a>
						</div>
											
					</div><!-- .wpauto-seo-tab-contents -->
					
					<?php
						echo '<ul class="wpauto-sticky-tab">';
							echo '<li><a href="#" class="wpauto-seo-save-settings wpauto-btn">'. esc_html__( 'Update', 'wpauto' ) .'</a></li>';
							echo '<li><a href="#" data-id="gpt"><i class="aip-ai"></i><span>'. esc_html__( 'AI Settings', 'wpauto' ) .'</span></a></li>';
							echo '<li><a href="#" data-id="meta"><i class="aip-meta"></i><span>'. esc_html__( 'Meta Settings', 'wpauto' ) .'</span></a></li>';
							echo '<li><a href="#" data-id="other"><i class="aip-seo-settings"></i><span>'. esc_html__( 'SEO Settings', 'wpauto' ) .'</span></a></li>';
							echo '<li><a href="#" data-id="translator"><i class="aip-google-translate"></i><span>'. esc_html__( 'Translator Settings', 'wpauto' ) .'</span></a></li>';
							echo '<li><a href="#" data-id="cron"><i class="aip-auto"></i><span>'. esc_html__( 'Cron Settings', 'wpauto' ) .'</span></a></li>';
						echo '</ul>';
					?>
					
				</div>
				
				
				
			</form>
		</div>
	</div>
	
	</div> <!-- .wpauto-main-wrap -->
	
</div>


<?php

/**
 * Calls the class on the post edit screen.
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
function call_WPAuto_SEO_Meta_Save() {
	new WPAuto_SEO_Meta_Save();
}

if ( is_admin() ) {
	add_action( 'load-post.php',     'call_WPAuto_SEO_Meta_Save' );
	add_action( 'load-post-new.php', 'call_WPAuto_SEO_Meta_Save' );
}

/**
 * The Class.
 */
class WPAuto_SEO_Meta_Save {

	/**
	 * Hook into the appropriate actions when the class is constructed.
	 */
	public function __construct() {
		
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ), 30 );
		
		add_action( 'save_post', array( $this, 'save' ) );
	}
	
	public function load_plugin_scripts($hook) {
		if ( 'edit.php' != $hook ) {
			wp_enqueue_script( 'wpauto-seo-admin-meta', WPAUTO_SEO_URL .'admin/assets/js/admin-meta.js', array('jquery'), '1.0.0', true );
		}
	}

	/**
	 * Adds the meta box container.
	 */
	public function add_meta_box( $post_type ) {
		
		add_meta_box(
			'some_meta_box_name',
			esc_html__( 'WPAuto SEO', 'wpauto' ),
			array( $this, 'render_meta_box_content' ),
			$post_type,
			/*'side',
			'low'*/
		);
		
		add_action( 'admin_enqueue_scripts', array( $this, 'load_plugin_scripts' ) );
		
	}

	/**
	 * Save the meta when the post is saved.
	 *
	 * @param int $post_id The ID of the post being saved.
	 */
	public function save( $post_id ) {

		/*
		 * We need to verify this came from the our screen and with proper authorization,
		 * because save_post can be triggered at other times.
		 */

		// Check if our nonce is set.
		if ( ! isset( $_POST['myplugin_inner_custom_box_nonce'] ) ) {
			return $post_id;
		}

		$nonce = $_POST['myplugin_inner_custom_box_nonce'];

		// Verify that the nonce is valid.
		if ( ! wp_verify_nonce( $nonce, 'myplugin_inner_custom_box' ) ) {
			return $post_id;
		}

		/*
		 * If this is an autosave, our form has not been submitted,
		 * so we don't want to do anything.
		 */
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return $post_id;
		}
		
		$post_type = sanitize_text_field( $_POST['post_type'] );
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$pt_is_enabled = isset( $options['enable_'.$post_type] ) && $options['enable_'.$post_type] == 1 ? true : false;
		
		// Check the user's permissions.
		if( !$pt_is_enabled ) {
			return $post_id;
		} 

		/* OK, it's safe for us to save the data now. */

		// save site data
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-data.php";
		$post_type = get_post_type( $post_id );
		wpauto_seo_site_data()->set_post_process_counts($post_type);
		
	}


	/**
	 * Render Meta Box content.
	 *
	 * @param WP_Post $post The post object.
	 */
	public function render_meta_box_content( $post ) {
		
		$post_type = get_post_type( $post->ID );

		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$pt_is_enabled = isset( $options['enable_'.$post_type] ) && $options['enable_'.$post_type] == 1 ? true : false;

		if( !$pt_is_enabled ) {
		?>
			<div class="wpauto-seo-meta">
				<div class="wpauto-seo-alert-warning">
					<?php
					printf(
						wp_kses(
							/* translators: 1: Post type name, 2: Link to settings page */
							__( 'Check whether current post type is choosed or not from settings page -> <strong>Enable AI Meta for %1$s</strong>: %2$s', 'wpauto' ),
							[
								'strong' => [],
								'a' => [ 'href' => [] ],
							]
						),
						esc_html( ucfirst( $post_type ) ),
						'<a href="' . esc_url( admin_url( 'admin.php?page=wpauto_seo' ) ) . '">' . esc_html__( 'Go to Settings', 'wpauto' ) . '</a>'
					);
					?>
				</div>
			</div>
		<?php
			return;
		}
		
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
		$supported_plugins = WPAuto_SEO_Init::get_supported_plugins();

		if( empty( $seo_plugin ) || $seo_plugin == 'none' ) {
		?>
			<div class="wpauto-seo-meta">
				<div class="wpauto-seo-alert-warning">
					<?php
					printf(
						wp_kses(
							// translators: %s is a link to the settings page
							__( 'Check whether installed/actived SEO plugin is choosed or not from settings page -> <strong>Choose Installed SEO Plugin</strong>: %s', 'wpauto' ),
							[
								'strong' => [],
								'a' => [ 'href' => [] ],
							]
						),
						'<a href="' . esc_url( admin_url( 'admin.php?page=wpauto_seo' ) ) . '">' . esc_html__( 'Go to Settings', 'wpauto' ) . '</a>'
					);
					?>
				</div>

			</div>
		<?php
			return;
		}

		// Add an nonce field so we can check for it later.
		wp_nonce_field( 'myplugin_inner_custom_box', 'myplugin_inner_custom_box_nonce' );

		// Use get_post_meta to retrieve an existing value from the database.
		$value = get_post_meta( $post->ID, '_my_meta_value_key', true );
		
		$generate_text = esc_html__( 'Generate All with AI', 'wpauto' );
		$seo_data = get_post_meta( $post->ID, 'wpauto_seo_data', true );
		//print_r( $seo_data );
		
		if( !empty( $seo_data ) ) {
			$generate_text = esc_html__( 'Regenerate All with AI', 'wpauto' );
		}
		
		//$override_title = isset( $options['override_title'] ) && $options['override_title'] == 1 ? true : false;
		$seo_meta_title = isset( $seo_data['meta_title'] ) ? $seo_data['meta_title'] : get_the_title( $post->ID );
		$seo_meta_ai_title = isset( $seo_data['meta_title'] ) ? $seo_data['meta_title'] : '';
		$seo_meta_desc = isset( $seo_data['meta_description'] ) ? $seo_data['meta_description'] : '';
		$seo_meta_keywords = isset( $seo_data['meta_keywords'] ) ? $seo_data['meta_keywords'] : '';
		$seo_meta_tags = isset( $seo_data['meta_tags'] ) ? $seo_data['meta_tags'] : '';
		
		global $post;
		$seo_meta_slug = $post->post_name;
		
		$post_meta_items = WPAuto_SEO_Init::get_option('enabled_'. $post_type .'_meta');
		
		?>
		<div class="wpauto-seo-meta">
			<input type="hidden" value="<?php echo esc_attr( $post->ID ); ?>" id="wpauto-seo-post-id" />
			<div class="wpauto-seo-customize-part">
				<div class="wpauto-seo-customize-fields">
					<?php $view_stat = 0; ?>
					<div class="wpauto-seo-fields-group">
						<p><?php esc_html_e( 'Selected SEO Plugin:', 'wpauto' ); ?> <strong><i><?php echo !empty( $seo_plugin ) ? esc_html( $supported_plugins[$seo_plugin] ) : '-'; ?></i></strong></p>
					</div>
					<?php if( !empty( $post_meta_items ) && in_array( 'title', $post_meta_items ) ): $view_stat++ ?>
					<?php 
						$title_gen_text = !empty( $seo_meta_ai_title ) ? esc_html__( 'Regenerate', 'wpauto' ) : esc_html__( 'Generate', 'wpauto' );
					?>
					<div class="wpauto-seo-fields-group">
						<span><?php esc_html_e( 'AI Meta Title:', 'wpauto' ); ?></span>
						<strong><?php echo esc_html( $seo_meta_ai_title ); ?></strong>
						<input type="hidden" name="wpauto_seo_opt[meta_title]" value="<?php echo esc_attr( $seo_meta_ai_title ); ?>" />						
						<div class="wpauto-seo-field-description"><a href="#" data-id="title" class="wpauto-seo-generate-indv"><?php echo esc_html( $title_gen_text ); ?> <?php esc_html_e( 'meta title', 'wpauto' ); ?></a></div>
					</div>
					<?php endif; ?>

					<?php if( !empty( $post_meta_items ) && in_array( 'desc', $post_meta_items ) ): $view_stat++ ?>
					<?php 
						$desc_gen_text = !empty( $seo_meta_desc ) ? esc_html__( 'Regenerate', 'wpauto' ) : esc_html__( 'Generate', 'wpauto' );
					?>
					<div class="wpauto-seo-fields-group">
						<span><?php esc_html_e( 'AI Meta Description:', 'wpauto' ); ?></span> 
						<strong><?php echo esc_html( $seo_meta_desc ); ?></strong>
						<input type="hidden" name="wpauto_seo_opt[meta_description]" value="<?php echo esc_textarea( $seo_meta_desc ); ?>" />
						<div class="wpauto-seo-field-description"><a href="#" data-id="description" class="wpauto-seo-generate-indv"><?php echo esc_html( $desc_gen_text ); ?> <?php esc_html_e( 'meta description', 'wpauto' ); ?></a></div>
					</div>
					<?php endif; ?>
					
					<?php if( !empty( $post_meta_items ) && in_array( 'keyword', $post_meta_items ) ): $view_stat++ ?>
					<?php 
						$key_gen_text = !empty( $seo_meta_keywords ) ? esc_html__( 'Regenerate', 'wpauto' ) : esc_html__( 'Generate', 'wpauto' );
					?>
					<div class="wpauto-seo-fields-group">
						<span><?php esc_html_e( 'AI Focus Keyword:', 'wpauto' ); ?></span>
						<strong><?php echo esc_html( $seo_meta_keywords ); ?></strong>
						<input type="hidden" name="wpauto_seo_opt[meta_keywords]" value="<?php echo esc_textarea( $seo_meta_keywords ); ?>" />
						<div class="wpauto-seo-field-description"><a href="#" data-id="keyword" class="wpauto-seo-generate-indv"><?php echo esc_html( $key_gen_text ); ?> <?php esc_html_e( 'meta keywords', 'wpauto' ); ?></a></div>
					</div>
					<?php endif; ?>
					<?php 						
						if( !empty( $post_meta_items ) && in_array( 'tags', $post_meta_items ) ): 
						$view_stat++ 
					?>
					<?php 
						$tag_gen_text = !empty( $seo_meta_tags ) ? esc_html__( 'Regenerate', 'wpauto' ) : esc_html__( 'Generate', 'wpauto' );
					?>
					<div class="wpauto-seo-fields-group">
						<span><?php esc_html_e( 'AI Post Tags:', 'wpauto' ); ?></span>
						<strong><?php echo esc_html( $seo_meta_tags ); ?></strong>
						<input type="hidden" name="wpauto_seo_opt[meta_tags]" value="<?php echo esc_textarea( $seo_meta_tags ); ?>" />
						<div class="wpauto-seo-field-description"><a href="#" data-id="tags" class="wpauto-seo-generate-indv"><?php echo esc_html( $tag_gen_text ); ?> <?php esc_html_e( 'post tags', 'wpauto' ); ?></a></div>
					</div>
					<?php endif; ?>
				</div>
				
				<p class="wpauto-seo-err"></p>
				<?php if( $view_stat != 0 ) : ?>
				<div class="wpauto-seo-generate-wrap">
					<?php wp_nonce_field( 'wpauto-seo-*&%#$^%*&(', 'wpauto_seo_meta_nonce' ); ?>
					<input type="button" class="wpauto-seo-generate button-primary" value="<?php echo esc_attr( $generate_text ); ?>" />
					<div class="wpauto-seo-loader">
						<img src="<?php echo esc_url( WPAUTO_SEO_URL . 'admin/assets/images/loader.gif' ); ?>" alt="<?php esc_html_e( 'Loader', 'wpauto' ); ?>"/>
					</div>
					<div class="wpauto-seo-ai-notes"><?php esc_html_e( 'Run after publishing the post', 'wpauto' ); ?></div>
				</div>
				<?php endif; ?>
				
			</div>
			
			
			
		</div>
		<?php		
	}
	
	public function trim_words( $keywords = '' ) {
		
		$final_desc = '';
		
		if( $keywords  ) {
			$keywords_arr = explode( " ", $keywords );
			foreach( $keywords_arr as $keyword ) {
				if( strlen( $final_desc ) < 150 ) $final_desc .= $keyword .' ';
			}
		}
		
		return $final_desc;
		
	}
	
}
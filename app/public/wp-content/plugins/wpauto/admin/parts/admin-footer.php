<?php 

/*
 * WPAuto Admin Header
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function wpauto_admin_footer_function() {
?>
	<div class="wpauto-campaign-selection">
		<a href="#" class="wpauto-close-campaign-window"><span class="aip-close"></span></a>
		<div class="wpauto-campaign-selection-inner">
			<h3><?php esc_html_e( 'Select campaign type for content generation', 'wpauto' ); ?></h3>
			<ul class="wpauto-nav">				
				<li class="wpauto-type-grid" data-campaign="gpt">
					<div class="wpauto-type-grid-inner">
						<i class="aip-open-ai"></i>
						<span class="wpauto-type-openai wpauto-type-title"><?php esc_html_e( 'OpenAI GPT', 'wpauto' ); ?></span>
					</div>
				</li>
				<li class="wpauto-type-grid" data-campaign="ai">
					<div class="wpauto-type-grid-inner">
						<i class="aip-openrouter"></i>
						<span class="wpauto-type-openai wpauto-type-title"><?php esc_html_e( 'OpenRouter', 'wpauto' ); ?></span>
					</div>
				</li>
				<li class="wpauto-type-grid" data-campaign="feed">
					<div class="wpauto-type-grid-inner">
						<i class="aip-feeds"></i>
						<span class="wpauto-type-multi wpauto-type-title"><?php esc_html_e( 'Feed', 'wpauto' ); ?></span>
					</div>
				</li>
				<li class="wpauto-type-grid" data-campaign="multi">
					<div class="wpauto-type-grid-inner">
						<i class="aip-layout-grid2-thumb"></i>
						<span class="wpauto-type-multi wpauto-type-title"><?php esc_html_e( 'Multi', 'wpauto' ); ?></span>
					</div>
				</li>
				<li class="wpauto-type-grid" data-campaign="single">
					<div class="wpauto-type-grid-inner">
						<i class="aip-layout-media-center"></i>
						<span class="wpauto-type-single wpauto-type-title"><?php esc_html_e( 'Single', 'wpauto' ); ?></span>
					</div>
				</li>				
				<li class="wpauto-type-grid" data-campaign="amazon">
					<div class="wpauto-type-grid-inner">
						<i class="aip-amazon"></i>
						<span class="wpauto-type-amazon wpauto-type-title"><?php esc_html_e( 'Amazon', 'wpauto' ); ?></span>
					</div>
				</li>
			</ul>
		</div>
	</div>
<?php
}
add_action('admin_footer', 'wpauto_admin_footer_function');
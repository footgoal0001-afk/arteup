<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_Campaign_Settings {
	
	private static $_instance = null;	
	
	public function __construct() {
	
		// meta framework 
		require_once WPAUTO_DIR ."/admin/plugin-options/framework.php";
		WPAuto_Options::$wpauto_options = get_option( 'wpauto_options' );
		
	}
	
	public function make_global_setting() {
		
		$this->global_config();
		
		$output = '<div class="wpauto-tab">';
			$output .= '<div class="wpauto-tab-list wputo-info-box">';
				$output .= '<ul class="tablinks-list">';
					$output .= WPAuto_Options::wp_as_put_section();
				$output .= '</ul>';
			$output .= '</div><!-- .wpauto-spinner-tab-list -->';
			$output .= '<div class="wpauto-tab-contents wputo-info-box">';
				$output .= '<div class="wpauto-controls">';
				$output .= WPAuto_Options::wp_as_put_field();
				$output .= '</div>';
			$output .= '</div><!-- .wpauto-spinner-tab-contents -->';
		$output .= '</div><!-- .wpauto-spinner-tab -->';
		
		// open ai settings
		//$output .= $this->get_open_ai_setting();
		
		return $output;
		
	}
	
	public function global_config() {
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'OpenAI', 'wpauto' ),
			'id'         => 'wpauto-openai',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'openai_api',
					'type'			=> 'text',
					'title'			=> 'OpenAI API Key',
					'description'	=> 'Check <a href="https://aipublish.com/how-to-find-your-openai-api-key-for-wordpress-automatic-plugin/" target="_blank">this tutorial</a> on how to get your API token'
				),
				array(
					'id'			=> 'openai_model',
					'type'			=> 'select',
					'title'			=> esc_html__( 'OpenAI GPT Model', 'wpauto' ),
					'choices'		=> [
						'gpt-3.5-turbo' => 'gpt-3.5-turbo',
						'gpt-4' => 'gpt-4',					
						'gpt-4o' => 'gpt-4o',
						'gpt-4o-mini' => 'gpt-4o-mini',
						'gpt-4-turbo' => 'gpt-4-turbo',
						'gpt-4-turbo-preview' => 'gpt-4-turbo-preview',
					],
					'default'		=> 'gpt-4o-mini',
				),
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'OpenRouter', 'wpauto' ),
			'id'         => 'wpauto-openrouter',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'openrouter_api',
					'type'			=> 'text',
					'title'			=> 'OpenRouter API Key',
					'description'	=> 'Check <a href="https://aipublish.com/how-to-find-your-openrouter-api-key-for-wordpress-automatic-plugin/" target="_blank">this tutorial</a> on how to get your API token'
				),
				array(
					'id'			=> 'openrouter_model',
					'type'			=> 'text',
					'title'			=> 'OpenRouter Model',
					'description'	=> '<a href="https://openrouter.ai/models" target="_blank">Get OpenRouter model here</a>. Copy and paste your OpenRouter model.'
				),
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'Image', 'wpauto' ),
			'id'         => 'wpauto-pro',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'pro_section',
					'type'			=> 'pro',
				)
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'Translator', 'wpauto' ),
			'id'         => 'wpauto-pro',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'pro_section',
					'type'			=> 'pro',
				)
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'Amazon', 'wpauto' ),
			'id'         => 'wpauto-pro',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'pro_section',
					'type'			=> 'pro',
				)
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'Spinner Settings', 'wpauto' ),
			'id'         => 'wpauto-pro',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'pro_section',
					'type'			=> 'pro',
				)
			)
		) );
		
		WPAuto_Options::wp_as_set_sub_section( array(
			'title'      => esc_html__( 'Cron', 'wpauto' ),
			'id'         => 'wpauto-pro',
			'icon_class' => 'bi bi-gear',
			'fields'	 => array(
				array(
					'id'			=> 'pro_section',
					'type'			=> 'pro',
				)
			)
		) );
		
	}
	
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}
	
}
function wpauto_campaign_settings() {
	return WPAuto_Campaign_Settings::instance();
}
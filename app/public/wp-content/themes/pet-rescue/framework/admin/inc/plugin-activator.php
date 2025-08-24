<?php
/**
 * @package 	WordPress
 * @subpackage 	Pet Rescue
 * @version 	1.3.9
 * 
 * TGM-Plugin-Activation 2.6.1
 * Created by CMSMasters
 * 
 */


require_once(get_template_directory() . '/framework/class/class-tgm-plugin-activation.php');


function cmsms_register_theme_plugins() { 
	$plugins = array( 
		array( 
			'name'					=> esc_html__('CMSMasters Importer', 'pet-rescue'), 
			'slug'					=> 'cmsmasters-importer', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/cmsmasters-importer.zip', 
			'required'				=> true, 
			'version'				=> '1.0.7', 
			'force_activation'		=> false, 
			'force_deactivation' 	=> true 
		), 
		array( 
			'name'					=> esc_html__('CMSMasters Content Composer', 'pet-rescue'), 
			'slug'					=> 'cmsms-content-composer', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/cmsms-content-composer.zip', 
			'required'				=> true, 
			'version'				=> '1.6.6', 
			'force_activation'		=> true, 
			'force_deactivation' 	=> true 
		),  
		array( 
			'name'					=> esc_html__('CMSMasters Custom Fonts', 'pet-rescue'), 
			'slug'					=> 'cmsmasters-custom-fonts', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/cmsmasters-custom-fonts.zip', 
			'required'				=> true, 
			'version'				=> '1.0.1', 
			'force_activation'		=> false, 
			'force_deactivation' 	=> false 
		), 
		array( 
			'name'					=> esc_html__('CMSMasters Mega Menu', 'pet-rescue'), 
			'slug'					=> 'cmsms-mega-menu', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/cmsms-mega-menu.zip', 
			'required'				=> true, 
			'version'				=> '1.2.5', 
			'force_activation'		=> false, 
			'force_deactivation' 	=> true 
		), 
		array( 
			'name' 					=> esc_html__('LayerSlider WP', 'pet-rescue'), 
			'slug' 					=> 'LayerSlider', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/LayerSlider.zip', 
			'required'				=> false, 
			'version'				=> '7.6.9', 
			'force_activation'		=> false, 
			'force_deactivation' 	=> false 
		), 
		array( 
			'name' 					=> esc_html__('Revolution Slider', 'pet-rescue'), 
			'slug' 					=> 'revslider', 
			'source'				=> get_template_directory() . '/framework/admin/inc/plugins/revslider.zip', 
			'required'				=> false, 
			'version'				=> '6.6.11', 
			'force_activation'		=> false, 
			'force_deactivation' 	=> false 
		), 
		array( 
			'name' 					=> esc_html__('HubSpot – CRM, Email Marketing, Live Chat, Forms & Analytics', 'pet-rescue'), 
			'slug' 					=> 'leadin', 
			'required' 				=> false 
		), 
		array( 
			'name'					=> esc_html__('Envato Market', 'pet-rescue'), 
			'slug'					=> 'envato-market', 
			'source'				=> 'https://envato.github.io/wp-envato-market/dist/envato-market.zip', 
			'required'				=> false 
		), 
		array( 
			'name'					=> esc_html__('GDPR Cookie Consent', 'pet-rescue'), 
			'slug'					=> 'cookie-law-info', 
			'required'				=> false 
		), 
		array( 
			'name' 					=> esc_html__('Contact Form 7', 'pet-rescue'), 
			'slug' 					=> 'contact-form-7', 
			'required' 				=> false 
		), 
		array( 
			'name' 					=> esc_html__('WooCommerce', 'pet-rescue'), 
			'slug' 					=> 'woocommerce', 
			'required'				=> false 
		),  
		array( 
			'name' 					=> esc_html__('PayPal Donations', 'pet-rescue'), 
			'slug' 					=> 'paypal-donations', 
			'required'				=> false 
		), 
		array( 
			'name' 					=> esc_html__('The Events Calendar', 'pet-rescue'), 
			'slug' 					=> 'the-events-calendar', 
			'required'				=> false 
		)
	);
	
	
	$config = array( 
		'id' => 				'pet-rescue', 
		'default_path' => 		'', 
		'menu' => 				'theme-required-plugins', 
		'strings' => array( 
			'page_title' => 	esc_html__('Theme Required & Recommended Plugins', 'pet-rescue'), 
			'menu_title' => 	esc_html__('Theme Plugins', 'pet-rescue'), 
			'return' => 		esc_html__('Return to Theme Required & Recommended Plugins', 'pet-rescue') 
		) 
	);
	
	
	tgmpa($plugins, $config);
}

add_action('tgmpa_register', 'cmsms_register_theme_plugins');


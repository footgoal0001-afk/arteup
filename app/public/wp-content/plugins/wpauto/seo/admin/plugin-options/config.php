<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once ABSPATH . 'wp-admin/includes/translation-install.php';
$translations = wp_get_available_translations();
$languages = [ 'en' => 'English (United States)' ];
foreach( $translations as $lang => $lang_info ) {
	$languages[$lang] = $lang_info['english_name'] .' - '. $lang_info['native_name'];
}

$gpt_models = [
	'gpt-3.5-turbo' => 'gpt-3.5-turbo',
	'gpt-4' => 'gpt-4',
	'gpt-4o' => 'gpt-4o',
	'gpt-4o-mini' => 'gpt-4o-mini',
	'gpt-4-turbo' => 'gpt-4-turbo',
	'gpt-4-turbo-preview' => 'gpt-4-turbo-preview',
];

WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'General', 'wpauto' ),
	'id'         => 'wpauto-seo-general-settings',
	'fields'	 => array(	
		array(
			'id'			=> 'enable_wpauto_seo',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable WPAuto SEO', 'wpauto' ),
		),
		
	) 
) );

WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'GPT', 'wpauto' ),
	'id'         => 'wpauto-seo-gpt-settings',
	'fields'	 => array(
		array(
			'id'			=> 'ai_type',
			'type'			=> 'select',
			'title'			=> esc_html__( 'Select AI', 'wpauto' ),
			'choices'		=> [
				'gpt' => 'OpenAI Chat GPT',
				'openrouter' => 'OpenRouter',
			],
			'default'		=> 'gpt'
		),
		array(
			'id'			=> 'gpt_model',
			'type'			=> 'select',
			'title'			=> esc_html__( 'Choose GPT Model', 'wpauto' ),
			'description'	=> 'Choose OpenAI Model or Leave this field default to get global settings OpenAI GPT Model will be default.',
			'choices'		=> [
				'' => 'Default',
				'gpt-3.5-turbo' => 'gpt-3.5-turbo',
				'gpt-4' => 'gpt-4',					
				'gpt-4o' => 'gpt-4o',
				'gpt-4o-mini' => 'gpt-4o-mini',
				'gpt-4-turbo' => 'gpt-4-turbo',
				'gpt-4-turbo-preview' => 'gpt-4-turbo-preview',
			],
			'default'		=> '',
			'required'		=> [ "ai_type", "=", [ "gpt" ] ]
		),
		array(
			'id'			=> 'openrouter_model',
			'type'			=> 'text',
			'title'			=> esc_html__( 'Choose OpenRouter Model', 'wpauto' ),
			'default'		=> 'qwen/qwen-vl-plus:free',
			'description'	=> '<a href="https://openrouter.ai/models" target="_blank">Get OpenRouter model here</a>. Copy and paste your OpenRouter model. Leave this field empty to get global settings OpenRouter model will be default.',
			'required'		=> [ "ai_type", "=", [ "openrouter" ] ]
		),
		array(
			'id'			=> 'plugin_name',
			'type'			=> 'select',
			'select2'		=> true,
			'multiple'		=> false,
			'title'			=> esc_html__( 'Choose an Installed SEO Plugin', 'wpauto' ),
			'choices'		=> WPAuto_SEO_Init::get_supported_plugins(),
			'default'		=> 'none',
			'description'	=> esc_html__( 'Select the installed SEO plugin on your site. This allows the generated SEO metadata to be placed in the selected SEO plugin.', 'wpauto' ),
		),
	) 
) );
WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'Meta', 'wpauto' ),
	'id'         => 'wpauto-seo-meta-settings',
	'fields'	 => array(		
		array(
			'id'			=> 'meta_title_char',
			'type'			=> 'text',
			'title'			=> esc_html__( 'Meta Title Characters Length', 'wpauto' ),
			'default'		=> '50',
		),
		array(
			'id'			=> 'meta_desc_char',
			'type'			=> 'text',
			'title'			=> esc_html__( 'Meta Description Characters Length', 'wpauto' ),
			'default'		=> '145',
		),
		array(
			'id'			=> 'n_tags',
			'type'			=> 'number',
			'title'			=> esc_html__( 'Number of Meta Tags', 'wpauto' ),
			'default'		=> 2,
			'description'	=> esc_html__( 'Mention the number of WordPress tags to generate (e.g., enter "2" to generate two tags).', 'wpauto' ),
		),
		array(
			'id'			=> 'n_keywords',
			'type'			=> 'number',
			'title'			=> esc_html__( 'Number of Keywords', 'wpauto' ),
			'default'		=> 2,
			'description'	=> esc_html__( 'Mention the number of keywords to generate (e.g., enter "2" to generate two keywords. But this may limit by choosen SEo plugin).', 'wpauto' ),
		),	
	) 
) );
	
WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'SEO', 'wpauto' ),
	'id'         => 'wpauto-seo-other-settings',
	'fields'	 => array(	
		array(
			'id'			=> 'enable_post',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable Post Meta', 'wpauto' ),
			'description'	=> esc_html__( 'Enable this option to generate and add meta information for SEO in the post. Uncheck the field for which you don"t want the meta to be generated.', 'wpauto' ),
		),
		array(
			'id'			=> 'enabled_post_meta',
			'type'			=> 'multicheck',
			'items'			=> [
				'title'		=> esc_html__( 'Title', 'wpauto' ),
				'desc'		=> esc_html__( 'Description', 'wpauto' ),
				'keyword'	=> esc_html__( 'Keyword', 'wpauto' ),
				'tags'		=> esc_html__( 'Tags', 'wpauto' ),
			],
			'default'		=> ['title','desc','tags'],
			'required'		=> array( "enable_post", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'enable_page',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable Page Meta', 'wpauto' ),
			'description'	=> esc_html__( 'Enable this option to generate and add meta information for SEO in the Page. Uncheck the field for which you don"t want the meta to be generated.', 'wpauto' ),
		),
		array(
			'id'			=> 'enabled_page_meta',
			'type'			=> 'multicheck',
			'items'			=> [
				'title'		=> esc_html__( 'Title', 'wpauto' ),
				'desc'		=> esc_html__( 'Description', 'wpauto' ),
				'keyword'	=> esc_html__( 'Keyword', 'wpauto' )
			],
			'default'		=> ['desc'],
			'required'		=> array( "enable_page", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'enable_product',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable Product Meta', 'wpauto' ),
			'description'	=> esc_html__( 'Enable this option to generate and add meta information for SEO in the Products. Uncheck the field for which you don"t want the meta to be generated.', 'wpauto' ),
		),
		array(
			'id'			=> 'enabled_product_meta',
			'type'			=> 'multicheck',
			'items'			=> [
				'title'		=> esc_html__( 'Title', 'wpauto' ),
				'desc'		=> esc_html__( 'Description', 'wpauto' ),
				'keyword'	=> esc_html__( 'Keyword', 'wpauto' ),
				'tags'		=> esc_html__( 'Tags', 'wpauto' ),
			],
			'default'		=> ['title','desc','tags'],
			'required'		=> array( "enable_product", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'override_meta_title',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Overwrite SEO Meta Title', 'wpauto' ),
			'description'	=> esc_html__( 'Check this option to overwrite the meta title. If meta already exists in the post type, it will be overwritten once. Uncheck to keep the existing meta title.', 'wpauto' ),
			//'required'		=> array( "enable_wpauto_seo", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'override_meta_description',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Overwrite SEO Meta Description', 'wpauto' ),
			'description'	=> esc_html__( 'Check this option to overwrite the meta description. If meta already exists in the post type, it will be overwritten once. Uncheck to keep the existing meta title.', 'wpauto' ),
			//'required'		=> array( "enable_wpauto_seo", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'override_meta_keyword',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Overwrite SEO Focus Keyword', 'wpauto' ),
			'description'	=> esc_html__( 'Check this option to overwrite the Focus Keyword. If meta already exists in the post type, it will be overwritten once. Uncheck to keep the existing meta title.', 'wpauto' ),
			//'required'		=> array( "enable_wpauto_seo", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'override_meta_tags',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Overwrite WordPress Post/Product Tags', 'wpauto' ),
			'description'	=> esc_html__( 'Check this option to overwrite the Tag. If tag already exists in the post type, it will be overwritten once. Uncheck to keep the existing meta title.', 'wpauto' ),
		),
		
	)
) );

WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'Translator', 'wpauto' ),
	'id'         => 'wpauto-seo-translator-settings',
	'fields'	 => array(
		array(
			'id'			=> 'lang',
			'type'			=> 'select',
			'select2'		=> true,
			'multiple'		=> false,
			'title'			=> esc_html__( 'Choose Language', 'wpauto' ),
			'choices'		=> $languages,
			'default'		=> 'en',
			'description'	=> esc_html__( 'Select the desired output language. This uses Google Translator.', 'wpauto' ),
			//'required'		=> array( "enable_wpauto_seo", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'enable_ai_translator',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable AI Translator', 'wpauto' ),
			'description'	=> esc_html__( 'Enable this option to translate content using AI. Select your desired language in the "Choose Language" field.', 'wpauto' ),
		),
	) 
) );

WPAuto_SEO_Options::wp_as_set_sub_section( array(
	'title'      => esc_html__( 'Cron', 'wpauto' ),
	'id'         => 'wpauto-seo-cron-settings',
	'fields'	 => array(
		array(
			'id'			=> 'cron_every',
			'type'			=> 'number',
			'title'			=> esc_html__( 'Set Time Interval', 'wpauto' ),
			'default'		=> '10',
			'required'		=> array( "enable_cron", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'cron_unit',
			'type'			=> 'select',
			'title'			=> esc_html__( 'Choose Time Unit(Minutes/Hours/Days)', 'wpauto' ),
			'choices' 		=> [
				'1' 	=> esc_html__( 'Minutes', 'wpauto' ),
				'60' 	=> esc_html__( 'Hours', 'wpauto' ),
				'1440' 	=> esc_html__( 'Days', 'wpauto' )
			],
			'default'	=> '1',
			'required'		=> array( "enable_cron", "=", array( 'true' ) )
		),
		array(
			'id'			=> 'cron_pause',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Pause Auto-Run', 'wpauto' )
		),		
		array(
			'id'			=> 'cron_external',
			'type'			=> 'checkbox',
			'title'			=> esc_html__( 'Enable External SEO Cron', 'wpauto' )
		),
		array(
			'id'			=> 'external_cron',
			'type'			=> 'cron',
			'required'		=> array( "cron_external", "=", array( 'true' ) )
		),
	)
) );
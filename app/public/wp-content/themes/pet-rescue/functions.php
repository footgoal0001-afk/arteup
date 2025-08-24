<?php
/**
 * @package 	WordPress
 * @subpackage 	Pet Rescue
 * @version		1.3.8
 * 
 * Main Theme Functions File
 * Created by CMSMasters
 * 
 */


// Current Theme Constants
if (!defined('CMSMS_SHORTNAME')) {
	define('CMSMS_SHORTNAME', 'pet-rescue');
}

if (!defined('CMSMS_FULLNAME')) {
	define('CMSMS_FULLNAME', 'Pet Rescue');
}

// CMSMasters Custom Fonts Compatibility
define('CMSMASTERS_CUSTOM_FONTS', true);


/*** START EDIT THEME PARAMETERS HERE ***/

// Theme Settings System Fonts List
if (!function_exists('cmsms_system_fonts_list')) {
	function cmsms_system_fonts_list() {
		$fonts = array( 
			"Arial, Helvetica, 'Nimbus Sans L', sans-serif" => 'Arial', 
			"Calibri, 'AppleGothic', 'MgOpen Modata', sans-serif" => 'Calibri', 
			"'Trebuchet MS', Helvetica, Garuda, sans-serif" => 'Trebuchet MS', 
			"'Comic Sans MS', Monaco, 'TSCu_Comic', cursive" => 'Comic Sans MS', 
			"Georgia, Times, 'Century Schoolbook L', serif" => 'Georgia', 
			"Verdana, Geneva, 'DejaVu Sans', sans-serif" => 'Verdana', 
			"Tahoma, Geneva, Kalimati, sans-serif" => 'Tahoma', 
			"'Lucida Sans Unicode', 'Lucida Grande', Garuda, sans-serif" => 'Lucida Sans', 
			"'Times New Roman', Times, 'Nimbus Roman No9 L', serif" => 'Times New Roman', 
			"'Courier New', Courier, 'Nimbus Mono L', monospace" => 'Courier New', 
		);
		
		
		return $fonts;
	}
}



// Theme Settings Google Fonts List
if (!function_exists('cmsms_google_fonts_list')) {
	function cmsms_google_fonts_list() {
		$fonts = array( 
			'Bitter:400,700,400italic|Bitter', 
			'Roboto:300,300italic,400,400italic,500,500italic,700,700italic|Roboto', 
			'Roboto+Condensed:400,400italic,700,700italic|Roboto Condensed', 
			'Open+Sans:300,300italic,400,400italic,700,700italic|Open Sans', 
			'Open+Sans+Condensed:300,300italic,700|Open Sans Condensed', 
			'Droid+Sans:400,700|Droid Sans', 
			'Droid+Serif:400,400italic,700,700italic|Droid Serif', 
			'PT+Sans:400,400italic,700,700italic|PT Sans', 
			'PT+Sans+Caption:400,700|PT Sans Caption', 
			'PT+Sans+Narrow:400,700|PT Sans Narrow', 
			'PT+Serif:400,400italic,700,700italic|PT Serif', 
			'Ubuntu:400,400italic,700,700italic|Ubuntu', 
			'Ubuntu+Condensed|Ubuntu Condensed', 
			'Headland+One|Headland One', 
			'Source+Sans+Pro:300,300italic,400,400italic,700,700italic|Source Sans Pro', 
			'Lato:400,400italic,700,700italic|Lato', 
			'Cuprum:400,400italic,700,700italic|Cuprum', 
			'Oswald:300,400,700|Oswald', 
			'Yanone+Kaffeesatz:300,400,700|Yanone Kaffeesatz', 
			'Lobster|Lobster', 
			'Lobster+Two:400,400italic,700,700italic|Lobster Two', 
			'Questrial|Questrial', 
			'Raleway:300,400,500,600,700|Raleway', 
			'Dosis:300,400,500,700|Dosis', 
			'Cutive+Mono|Cutive Mono', 
			'Quicksand:300,400,700|Quicksand', 
			'Titillium+Web:300,300italic,400,400italic,600,600italic,700,700italic|Titillium Web', 
			'Montserrat:400,700|Montserrat', 
			'Cookie|Cookie', 
		);
		
		
		return $fonts;
	}
}



// Theme Settings Font Weights List
if (!function_exists('cmsms_font_weight_list')) {
	function cmsms_font_weight_list() {
		$list = array( 
			'normal' => 	'normal', 
			'100' => 		'100', 
			'200' => 		'200', 
			'300' => 		'300', 
			'400' => 		'400', 
			'500' => 		'500', 
			'600' => 		'600', 
			'700' => 		'700', 
			'800' => 		'800', 
			'900' => 		'900', 
			'bold' => 		'bold', 
			'bolder' => 	'bolder', 
			'lighter' => 	'lighter', 
		);
		
		
		return $list;
	}
}



// Theme Settings Font Styles List
if (!function_exists('cmsms_font_style_list')) {
	function cmsms_font_style_list() {
		$list = array( 
			'normal' => 	'normal', 
			'italic' => 	'italic', 
			'oblique' => 	'oblique', 
			'inherit' => 	'inherit', 
		);
		
		
		return $list;
	}
}



// Theme Settings Text Transforms List
if (!function_exists('cmsms_text_transform_list')) {
	function cmsms_text_transform_list() {
		$list = array( 
			'none' => esc_html__('none', 'pet-rescue'), 
			'uppercase' => esc_html__('uppercase', 'pet-rescue'), 
			'lowercase' => esc_html__('lowercase', 'pet-rescue'), 
			'capitalize' => esc_html__('capitalize', 'pet-rescue'), 
		);
		
		
		return $list;
	}
}



// Theme Settings Text Decorations List
if (!function_exists('cmsms_text_decoration_list')) {
	function cmsms_text_decoration_list() {
		$list = array( 
			'none' => esc_html__('none', 'pet-rescue'), 
			'underline' => esc_html__('underline', 'pet-rescue'), 
			'overline' => esc_html__('overline', 'pet-rescue'), 
			'line-through' => esc_html__('line-through', 'pet-rescue'), 
		);
		
		
		return $list;
	}
}



// Theme Settings Custom Color Schemes
if (!function_exists('cmsms_custom_color_schemes_list')) {
	function cmsms_custom_color_schemes_list() {
		$list = array( 
			'first' => esc_html__('Custom 1', 'pet-rescue'), 
			'second' => esc_html__('Custom 2', 'pet-rescue'), 
			'third' => esc_html__('Custom 3', 'pet-rescue'), 
		);
		
		
		return $list;
	}
}



// WP Color Picker Palettes
if (!function_exists('cmsms_color_picker_palettes')) {
	function cmsms_color_picker_palettes() {
		$palettes = array( 
			'#3d3d3d', 
			'#8e393d', 
			'#f4ae40', 
			'#87827e', 
			'#373737', 
			'#ffffff', 
			'#faf9f7', 
			'#e5e5e5' 
		);
		
		
		return $palettes;
	}
}

/*** STOP EDIT THEME PARAMETERS HERE ***/


// CMSMasters Importer Compatibility
define('CMSMASTERS_IMPORTER', true);

// Theme Plugin Support Constants
if (class_exists('Tribe__Events__Main')) {
	define('CMSMASTERS_EVENTS_CALENDAR', true);
} else {
	define('CMSMASTERS_EVENTS_CALENDAR', false);
}

// Change FS Method
if (!defined('FS_METHOD')) {
	define('FS_METHOD', 'direct');
}



// Theme Image Thumbnails Size
if (!function_exists('cmsms_image_thumbnail_list')) {
	function cmsms_image_thumbnail_list() {
		$list = array( 
			'small-thumb' => array( 
				'width' => 		55, 
				'height' => 	55, 
				'crop' => 		true 
			), 
			'square-thumb' => array( 
				'width' => 		250, 
				'height' => 	250, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Square', 'pet-rescue') 
			), 
			'blog-masonry-thumb' => array( 
				'width' => 		580, 
				'height' => 	390, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Masonry Blog', 'pet-rescue') 
			), 
			'project-thumb' => array( 
				'width' => 		580, 
				'height' => 	460, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Project', 'pet-rescue') 
			), 
			'project-masonry-thumb' => array( 
				'width' => 		580, 
				'height' => 	9999, 
				'title' => 		esc_attr__('Masonry Project', 'pet-rescue') 
			), 
			'post-thumbnail' => array( 
				'width' => 		820, 
				'height' => 	490, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Featured', 'pet-rescue') 
			), 
			'masonry-thumb' => array( 
				'width' => 		820, 
				'height' => 	9999, 
				'title' => 		esc_attr__('Masonry', 'pet-rescue') 
			), 
			'full-thumb' => array( 
				'width' => 		1160, 
				'height' => 	700, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Full', 'pet-rescue') 
			), 
			'project-full-thumb' => array( 
				'width' => 		1160, 
				'height' => 	920, 
				'crop' => 		true, 
				'title' => 		esc_attr__('Project Full', 'pet-rescue') 
			), 
			'full-masonry-thumb' => array( 
				'width' => 		1160, 
				'height' => 	9999, 
				'title' => 		esc_attr__('Masonry Full', 'pet-rescue') 
			) 
		);
		
		
		return $list;
	}
}



// Theme Settings All Color Schemes List
if (!function_exists('cmsms_all_color_schemes_list')) {
	function cmsms_all_color_schemes_list() {
		$list = array( 
			'default' => 		esc_html__('Default', 'pet-rescue'), 
			'header' => 		esc_html__('Header', 'pet-rescue'), 
			'header_top' => 	esc_html__('Header Top', 'pet-rescue'), 
			'header_bottom' => 	esc_html__('Header Bottom', 'pet-rescue'), 
			'footer' => 		esc_html__('Footer', 'pet-rescue') 
		);
		
		
		$out = array_merge($list, cmsms_custom_color_schemes_list());
		
		
		return $out;
	}
}



// Theme Settings Color Schemes List
if (!function_exists('cmsms_color_schemes_list')) {
	function cmsms_color_schemes_list() {
		$list = cmsms_all_color_schemes_list();
		
		
		unset($list['header']);
		
		unset($list['header_top']);
		
		unset($list['header_bottom']);
		
		
		$out = array_merge($list, cmsms_custom_color_schemes_list());
		
		
		return $out;
	}
}



// Theme Settings Color Schemes Default Colors
if (!function_exists('cmsms_color_schemes_defaults')) {
	function cmsms_color_schemes_defaults() {
		$list = array( 
			'default' => array( // content default color scheme
				'color' => 		'#3d3d3d|100', 
				'link' => 		'#8e393d|100', 
				'second' => 	'#f4ae40|100', 
				'hover' => 		'#87827e|100', 
				'heading' => 	'#373737|100', 
				'bg' => 		'#ffffff|100', 
				'alternate' => 	'#faf9f7|100', 
				'bg_box' => 	'#ffffff|100', 
				'border' => 	'#e5e5e5|100' 
			), 
			'header' => array( // Header color scheme
				'color' => 				'#ffffff|100', 
				'link' => 				'#f4ae40|100', 
				'hover' => 				'#2e2b29|100', 
				'subtitle' => 			'#ffffff|100', 
				'bg' => 				'#191c1e|70', 
				'bg_scroll' => 			'#191c1e|80', 
				'hover_bg' => 			'#f4ae40|100', 
				'border' => 			'#ffffff|20', 
				'dropdown_link' => 		'#ffffff|100', 
				'dropdown_hover' => 	'#f4ae40|100', 
				'dropdown_subtitle' => 	'#ffffff|100', 
				'dropdown_bg' => 		'#8e393d|100', 
				'dropdown_hover_bg' => 	'#ffffff|5', 
				'dropdown_border' => 	'#ffffff|8' 
			), 
			'header_top' => array( // Header Top color scheme
				'color' => 				'#ffffff|20', 
				'link' => 				'#838383|100', 
				'hover' => 				'#ffffff|100', 
				'bg' => 				'#191c1e|100', 
				'border' => 			'#000000|20', 
				'dropdown_link' => 		'#838383|100', 
				'dropdown_hover' => 	'#ffffff|100', 
				'dropdown_bg' => 		'#3d3d3d|100', 
				'dropdown_border' => 	'#333333|100' 
			), 
			'header_bottom' => array( // Header Bottom color scheme
				'color' => 				'#707070|100', 
				'link' => 				'#ffffff|100', 
				'hover' => 				'#2e2b29|100', 
				'subtitle' => 			'#ffffff|100', 
				'bg' => 				'#191c1e|70', 
				'bg_scroll' => 			'#191c1e|80', 
				'hover_bg' => 			'#f4ae40|100', 
				'border' => 			'#ffffff|20', 
				'dropdown_link' => 		'#9e9e9e|100', 
				'dropdown_hover' => 	'#3d3d3d|100', 
				'dropdown_subtitle' => 	'#9e9e9e|100', 
				'dropdown_bg' => 		'#ffffff|100', 
				'dropdown_hover_bg' => 	'#fbfbfb|100', 
				'dropdown_border' => 	'#ebebeb|100' 
			), 
			'footer' => array( // Footer color scheme
				'color' => 		'#ffffff|100', 
				'link' => 		'#f0b04c|100', 
				'second' => 	'#f4ae40|100', 
				'hover' => 		'#ffffff|100', 
				'heading' => 	'#ffffff|100', 
				'bg' => 		'#953c40|100', 
				'alternate' => 	'#414141|100', 
				'bg_box' => 	'#ffffff|100', 
				'border' => 	'#a05053|100' 
			), 
			'first' => array( // custom color scheme 1
				'color' => 		'#ffffff|100', 
				'link' => 		'#ffffff|100', 
				'second' => 	'#f4ae40|100', 
				'hover' => 		'#ffffff|70', 
				'heading' => 	'#ffffff|100', 
				'bg' => 		'#3d3d3d|100', 
				'alternate' => 	'#414141|100', 
				'bg_box' => 	'#ffffff|100', 
				'border' => 	'#5a5a5a|100' 
			), 
			'second' => array( // custom color scheme 2
				'color' => 		'#f4ae40|100', 
				'link' => 		'#ffffff|100', 
				'second' => 	'#f4ae40|100', 
				'hover' => 		'#f4ae40|100', 
				'heading' => 	'#ffffff|100', 
				'bg' => 		'#953c40|100', 
				'alternate' => 	'#fbfbfb|100', 
				'bg_box' => 	'#ffffff|100', 
				'border' => 	'#a05053|100' 
			), 
			'third' => array( // custom color scheme 3
				'color' => 		'#707070|100', 
				'link' => 		'#8e393d|100', 
				'second' => 	'#f4ae40|100', 
				'hover' => 		'#ffffff|100', 
				'heading' => 	'#ffffff|100', 
				'bg' => 		'#ffffff|100', 
				'alternate' => 	'#ffffff|10', 
				'bg_box' => 	'#ffffff|100', 
				'border' => 	'#ffffff|100' 
			) 
		);
		
		
		return $list;
	}
}



// CMSMasters Framework Directories Constants
if (!defined('CMSMS_FRAMEWORK')) {
	define('CMSMS_FRAMEWORK', get_template_directory() . '/framework');
}

if (!defined('CMSMS_ADMIN')) {
	define('CMSMS_ADMIN', CMSMS_FRAMEWORK . '/admin');
}

if (!defined('CMSMS_SETTINGS')) {
	define('CMSMS_SETTINGS', CMSMS_ADMIN . '/settings');
}

if (!defined('CMSMS_OPTIONS')) {
	define('CMSMS_OPTIONS', CMSMS_ADMIN . '/options');
}

if (!defined('CMSMS_ADMIN_INC')) {
	define('CMSMS_ADMIN_INC', CMSMS_ADMIN . '/inc');
}

if (!defined('CMSMS_CLASS')) {
	define('CMSMS_CLASS', CMSMS_FRAMEWORK . '/class');
}

if (!defined('CMSMS_FUNCTION')) {
	define('CMSMS_FUNCTION', CMSMS_FRAMEWORK . '/function');
}

if (!defined('CMSMS_COMPOSER')) {
	define('CMSMS_COMPOSER', get_template_directory() . '/cmsms-c-c');
}

define('CMSMASTERS_DEMO_FILES_PATH', get_template_directory() . '/framework/admin/inc/demo-content/');



// Load Framework Parts
require_once(CMSMS_CLASS . '/Browser.php');

if (class_exists('Cmsmasters_Theme_Importer')) {
	require_once(CMSMS_ADMIN_INC . '/demo-content-importer.php');
}

require_once(CMSMS_SETTINGS . '/cmsms-theme-settings.php');

require_once(CMSMS_OPTIONS . '/cmsms-theme-options.php');

require_once(CMSMS_ADMIN_INC . '/admin-scripts.php');

require_once(CMSMS_ADMIN_INC . '/plugin-activator.php');

require_once(CMSMS_CLASS . '/widgets.php');

require_once(CMSMS_FUNCTION . '/breadcrumbs.php');

require_once(CMSMS_FUNCTION . '/likes.php');

require_once(CMSMS_FUNCTION . '/pagination.php');

require_once(CMSMS_FUNCTION . '/single-comment.php');

require_once(CMSMS_FUNCTION . '/theme-functions.php');

require_once(CMSMS_FUNCTION . '/theme-fonts.php');

require_once(CMSMS_FUNCTION . '/theme-colors-primary.php');

require_once(CMSMS_FUNCTION . '/theme-colors-secondary.php');

require_once(CMSMS_FUNCTION . '/template-functions.php');

require_once(CMSMS_FUNCTION . '/template-functions-post.php');

require_once(CMSMS_FUNCTION . '/template-functions-project.php');

require_once(CMSMS_FUNCTION . '/template-functions-profile.php');

require_once(CMSMS_FUNCTION . '/template-functions-shortcodes.php');

require_once(CMSMS_FUNCTION . '/template-functions-widgets.php');


$cmsms_wp_version = get_bloginfo('version');

if (version_compare($cmsms_wp_version, '5', '>=') || function_exists('is_gutenberg_page')) {
	require_once(get_template_directory() . '/gutenberg/cmsms-module-functions.php');
}


if (class_exists('Cmsms_Content_Composer')) {
	require_once(CMSMS_COMPOSER . '/filters/cmsms-c-c-atts-filters.php');
}

// WooCommerce functions
if (class_exists('woocommerce')) {
	require_once(get_template_directory() . '/woocommerce/cmsms-woo-functions.php');
}

// Events functions
if (CMSMASTERS_EVENTS_CALENDAR) {
	require_once(get_template_directory() . '/tribe-events/cmsms-events-functions.php');
}



// Load Theme Local File
if (!function_exists('cmsms_load_theme_textdomain')) {
	function cmsms_load_theme_textdomain() {
		$locale = get_locale();
		
		
		load_theme_textdomain('pet-rescue', CMSMS_FRAMEWORK . '/languages');
		
		
		$locale_file = CMSMS_FRAMEWORK . '/languages/' . $locale . '.php';
		
		
		if (is_readable($locale_file)) {
			require_once($locale_file);
		}
	}
}

// Load Theme Local File Action
if (!has_action('after_setup_theme', 'cmsms_load_theme_textdomain')) {
	add_action('after_setup_theme', 'cmsms_load_theme_textdomain');
}



// Framework Activation & Data Import
if (!function_exists('cmsms_theme_activation')) {
	function cmsms_theme_activation() {
		if (get_option('cmsms_active_theme') != CMSMS_SHORTNAME) {
			add_option('cmsms_active_theme', CMSMS_SHORTNAME, '', 'yes');
			
			
			cmsms_add_global_options();
			
			
			cmsms_add_global_icons();
			
			
			wp_redirect(esc_url(admin_url('admin.php?page=cmsms-settings&upgraded=true')));
		}
	}
}

add_action('after_switch_theme', 'cmsms_theme_activation');



// Framework Deactivation
if (!function_exists('cmsms_theme_deactivation')) {
	function cmsms_theme_deactivation() {
		delete_option('cmsms_active_theme');
	}
}

// Framework Deactivation Action
if (!has_action('switch_theme', 'cmsms_theme_deactivation')) {
	add_action('switch_theme', 'cmsms_theme_deactivation');
}



// Plugin Activation Regenerate Styles
if (!function_exists('cmsms_plugin_activation')) {
	function cmsms_plugin_activation($plugin, $network_activation) {
		update_option('cmsms_plugin_activation', 'true');
		
		
		if ($plugin == 'classic-editor/classic-editor.php') {
			update_option('classic-editor-replace', 'no-replace');
		}
	}
}

add_action('activated_plugin', 'cmsms_plugin_activation', 10, 2);


if (!function_exists('cmsms_plugin_activation_regenerate')) {
	function cmsms_plugin_activation_regenerate() {
		if (!get_option('cmsms_plugin_activation')) {
			add_option('cmsms_plugin_activation', 'false');
		}
		
		if (get_option('cmsms_plugin_activation') != 'false') {
			cmsms_regenerate_styles();
			
			cmsms_add_global_options();
			
			cmsms_add_global_icons();
			
			
			update_option('cmsms_plugin_activation', 'false');
		}
	}
}

add_action('init', 'cmsms_plugin_activation_regenerate');


function cmsms_run_reinit_import_options($post_id, $key, $value) {
	if (!get_post_meta($post_id, 'cmsms_heading', true)) {
		$custom_post_meta_fields = get_custom_all_meta_fields();
		
		foreach ($custom_post_meta_fields as $field) {
			if ( 
				$field['type'] != 'tabs' && 
				$field['type'] != 'tab_start' && 
				$field['type'] != 'tab_finish' && 
				$field['type'] != 'content_start' && 
				$field['type'] != 'content_finish' 
			) {
				update_post_meta($post_id, $field['id'], $field['std']);
			}
		}
	}
	
	
	if ($key === 'cmsms_composer_show' && $value === 'true') {
		update_post_meta($post_id, 'cmsms_gutenberg_show', 'true');
	}
}

add_action('import_post_meta', 'cmsms_run_reinit_import_options', 10, 3);


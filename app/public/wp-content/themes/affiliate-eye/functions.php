<?php

/**
 * Affiliate Eye functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Affiliate Eye
 */
$affiliate_eye_theme = wp_get_theme();
$affiliate_eye_textdomain = $affiliate_eye_theme->get('TextDomain');


if (!defined('AFFILIATE_EYE_VERSION')) {

	define('AFFILIATE_EYE_VERSION', $affiliate_eye_theme->get('Version'));
}

if (!function_exists('affiliate_eye_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function affiliate_eye_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Affiliate Eye, use a find and replace
		 * to change 'affiliate-eye' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('affiliate-eye', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');


		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'main-menu' => esc_html__('Main Menu', 'affiliate-eye'),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'affiliate_eye_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');

		/*
		 * Add support for WordPress block editor features
		 */
		add_theme_support('wp-block-styles');
		add_theme_support('responsive-embeds');
		add_theme_support('editor-styles');
		add_theme_support('align-wide');

		// Add default color palette
		add_theme_support('editor-color-palette', array(
			array(
				'name'  => esc_html__('Primary', 'affiliate-eye'),
				'slug'  => 'primary',
				'color' => '#007bff',
			),
			array(
				'name'  => esc_html__('Secondary', 'affiliate-eye'),
				'slug'  => 'secondary',
				'color' => '#6c757d',
			),
			array(
				'name'  => esc_html__('Dark', 'affiliate-eye'),
				'slug'  => 'dark',
				'color' => '#343a40',
			),
			array(
				'name'  => esc_html__('Light', 'affiliate-eye'),
				'slug'  => 'light',
				'color' => '#f8f9fa',
			),
		));

		// Add default font sizes
		add_theme_support('editor-font-sizes', array(
			array(
				'name' => esc_html__('Small', 'affiliate-eye'),
				'slug' => 'small',
				'size' => 14,
			),
			array(
				'name' => esc_html__('Normal', 'affiliate-eye'),
				'slug' => 'normal',
				'size' => 16,
			),
			array(
				'name' => esc_html__('Large', 'affiliate-eye'),
				'slug' => 'large',
				'size' => 20,
			),
			array(
				'name' => esc_html__('Huge', 'affiliate-eye'),
				'slug' => 'huge',
				'size' => 24,
			),
		));

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
		add_editor_style('assets/css/editor-style.css');
	}
endif;
add_action('after_setup_theme', 'affiliate_eye_setup');



/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function affiliate_eye_content_width()
{
	$GLOBALS['content_width'] = apply_filters('affiliate_eye_content_width', 1170);
}
add_action('after_setup_theme', 'affiliate_eye_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function affiliate_eye_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'affiliate-eye'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'affiliate-eye'),
			'before_widget' => '<section id="%1$s" class="widget bg-light mb-4 p-3 %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'affiliate_eye_widgets_init');

/**
 * Register custom fonts.
 */
function affiliate_eye_fonts_url()
{
	$fonts_url = '';

	$font_families = array();

	$font_families[] = 'Poppins:400,400i,700,700i';
	$font_families[] = 'Inter:400,400i,700,700i';

	$query_args = array(
		'family' => urlencode(implode('|', $font_families)),
		'subset' => urlencode('latin,latin-ext'),
	);

	$fonts_url = add_query_arg($query_args, 'https://fonts.googleapis.com/css');


	return esc_url_raw($fonts_url);
}


/**
 * Enqueue scripts and styles.
 */
function affiliate_eye_scripts()
{
	wp_enqueue_style('affiliate-eye-google-font', affiliate_eye_fonts_url(), array(), null);
	wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css', array(), '5.2.2', 'all');
	wp_enqueue_style('fontawesome', get_template_directory_uri() . '/assets/css/all.css', array(), '5.15.3');
	wp_enqueue_style('affiliate-eye-block-style', get_template_directory_uri() . '/assets/css/block.css', array(), AFFILIATE_EYE_VERSION);
	wp_enqueue_style('affiliate-eye-default-style', get_template_directory_uri() . '/assets/css/default-style.css', array(), AFFILIATE_EYE_VERSION);
	wp_enqueue_style('affiliate-eye-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), AFFILIATE_EYE_VERSION);
	wp_enqueue_style('affiliate-eye-style', get_stylesheet_uri(), array(), AFFILIATE_EYE_VERSION);
	wp_enqueue_style('affiliate-eye-responsive-style', get_template_directory_uri() . '/assets/css/responsive.css', array(), AFFILIATE_EYE_VERSION);

	wp_enqueue_script('masonry');
	wp_enqueue_script('affiliate-eye-mobile-menu', get_template_directory_uri() . '/assets/js/mobile-menu.js', array(), AFFILIATE_EYE_VERSION, true);
	wp_enqueue_script('jquery.ticker', get_template_directory_uri() . '/assets/js/ticker.js', array('jquery'), '1.2.1', true);
	wp_enqueue_script('affiliate-eye-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array('jquery'), AFFILIATE_EYE_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'affiliate_eye_scripts');

function affiliate_eye_gb_block_style()
{
	wp_enqueue_style('affiliate-eye-admin-google-font', affiliate_eye_fonts_url(), array(), null);
}
add_action('enqueue_block_assets', 'affiliate_eye_gb_block_style');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */

require get_template_directory() . '/inc/template-functions.php';

/**
 * Add tem plugin activation
 */
require get_template_directory() . '/inc/class-tgm-plugin-activation.php';
require get_template_directory() . '/inc/recomended-plugin.php';
require get_template_directory() . '/inc/info/class-customize.php';
if (is_admin()) {
	require_once trailingslashit(get_template_directory()) . 'inc/about/about.php';
}

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

// Load all actions file
require get_template_directory() . '/actions/header-actions.php';

/**
 * Filter the except length to 20 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
add_filter('excerpt_more', '__return_empty_string', 999);
function affiliate_eye_excerpt_length($length)
{
	if (is_admin()) {
		return $length;
	} else {
		return 20;
	}
}
add_filter('excerpt_length', 'affiliate_eye_excerpt_length', 999);

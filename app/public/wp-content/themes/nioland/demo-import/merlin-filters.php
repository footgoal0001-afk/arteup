<?php
/**
 * Available filters for extending Merlin WP.
 *
 * @package   Merlin WP
 * @version   @@pkg.version
 * @link      https://merlinwp.com/
 * @author    Rich Tabor, from ThemeBeans.com & the team at ProteusThemes.com
 * @copyright Copyright (c) 2018, Merlin WP of Inventionn LLC
 * @license   Licensed GPLv3 for Open Source Use
 */

/**
 * Filter the home page title from your demo content.
 * If your demo's home page title is "Home", you don't need this.
 *
 * @param string $output Home page title.
 */
function prefix_merlin_content_home_page_title( $output ) {
	return 'My front page';
}
add_filter( 'merlin_content_home_page_title', 'prefix_merlin_content_home_page_title' );

/**
 * Filter the blog page title from your demo content.
 * If your demo's blog page title is "Blog", you don't need this.
 *
 * @param string $output Index blogroll page title.
 */
function prefix_merlin_content_blog_page_title( $output ) {
	return 'Journal';
}
add_filter( 'merlin_content_blog_page_title', 'prefix_merlin_content_blog_page_title' );

/**
 * Add your widget area to unset the default widgets from.
 * If your theme's first widget area is "sidebar-1", you don't need this.
 *
 * @see https://stackoverflow.com/questions/11757461/how-to-populate-widgets-on-sidebar-on-theme-activation
 *
 * @param  array $widget_areas Arguments for the sidebars_widgets widget areas.
 * @return array of arguments to update the sidebars_widgets option.
 */
function prefix_merlin_unset_default_widgets_args( $widget_areas ) {

	$widget_areas = array(
		'sidebar-blog' => array(),
	);

	return $widget_areas;
}
add_filter( 'merlin_unset_default_widgets_args', 'prefix_merlin_unset_default_widgets_args' );

/**
 * Custom content for the generated child theme's functions.php file.
 *
 * @param string $output Generated content.
 * @param string $slug Parent theme slug.
 */
function prefix_generate_child_functions_php( $output, $slug ) {

	$slug_no_hyphens = strtolower( preg_replace( '#[^a-zA-Z]#', '', $slug ) );

	$output = "
		<?php
		/**
		 * Theme functions and definitions.
		 */
		function {$slug_no_hyphens}_child_enqueue_styles() {

		    if ( SCRIPT_DEBUG ) {
		        wp_enqueue_style( '{$slug}-style' , get_template_directory_uri() . '/style.css' );
		    } else {
		        wp_enqueue_style( '{$slug}-minified-style' , get_template_directory_uri() . '/style.min.css' );
		    }

		    wp_enqueue_style( '{$slug}-child-style',
		        get_stylesheet_directory_uri() . '/style.css',
		        array( '{$slug}-style' ),
		        wp_get_theme()->get('Version')
		    );
		}

		add_action(  'wp_enqueue_scripts', '{$slug_no_hyphens}_child_enqueue_styles' );\n
	";

	// Let's remove the tabs so that it displays nicely.
	$output = trim( preg_replace( '/\t+/', '', $output ) );

	// Filterable return.
	return $output;
}
add_filter( 'merlin_generate_child_functions_php', 'prefix_generate_child_functions_php', 10, 2 );

/**
 * Define the demo import files (remote files).
 *
 * To define imports, you just have to add the following code structure,
 * with your own values to your theme (using the 'merlin_import_files' filter).
 */
function prefix_merlin_import_files() {
	return array( 
		   // home 1 to 8 start
		   array(
			'import_file_name'           => 'Home Analytics',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-1.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-1-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 2 Business Expense Tracker',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-2.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-6-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 3 Business Expense',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-3.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-4-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 4 Business Management',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-4.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-10-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 5 Language Learning',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-5.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-13-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 6 Project Manage',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',  
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-6.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			), 
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-17-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 7 Help Desk',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-7.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-19-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  array(
			'import_file_name'           => 'Home 8 Green Tech',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-1/demo-1.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-1/redux-8.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-greentech.zip',
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-22-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d1/',
		  ),
		  // home 1 to 8 end
		  // home 9 to 13 Start
		  array(
			'import_file_name'           => 'Home 9 Kids Course Startup',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-2/demo-2.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-2/redux-9.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			), 
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-5-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d2',
		  ),
		  array(
			'import_file_name'           => 'Home 10 Live Chat App Software',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-2/demo-2.xml',  
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-2/redux-10.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			), 
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-3-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d2',
		  ),
		  array(
			'import_file_name'           => 'Home 11 Digital Business SAAS',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-2/demo-2.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-2/redux-11.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-7-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d2',
		  ),
		  array(
			'import_file_name'           => 'Home 12 Business Subscription',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-2/demo-2.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-2/redux-12.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-11-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d2',
		  ),
		  array(
			'import_file_name'           => 'Home 13 Project Management',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-2/demo-2.xml',   
			'import_redux'               => array(
			  array(
			  'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-2/redux-13.json',
			  'option_name' => 'nioland_theme_mod',
			  ),
			),
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-18-min.png',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d2',
		  ),
		  // home 9 to 13 end
		  // home 14 to 18 Start
		  array(
			'import_file_name'           => 'Home 14 Business Analytics',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-3/demo-3.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-16-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-3/redux-14.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d3',
		  ),
		  array(
			'import_file_name'           => 'Home 15 Business Consulting',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-3/demo-3.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-20-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-3/redux-15.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_rev_slider_file_url'     => 'https://themepanthers.com/nioland/demo-content/slider-home15.zip',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d3',
		  ),
		  array(
			'import_file_name'           => 'Home 16 Podcast App',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-3/demo-3.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-23-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-3/redux-16.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d3',
		  ),
		  array(
			'import_file_name'           => 'Home 17 Collaboration tool',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-3/demo-3.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-2-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-3/redux-17.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d3',
		  ),
		  array(
			'import_file_name'           => 'Home 18 Business Solutions',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-3/demo-3.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-3/redux-18.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d3',
		  ),
		  // home 14 to 18 End
		  // home 19 to 23 Start
		  array(
			'import_file_name'           => 'Home 19 Crypto Profile',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-4/demo-41.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-4/redux-19.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d4',
		  ),
		  array(
			'import_file_name'           => 'Home 20 Data-driven Business',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-4/demo-41.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-4/redux-20.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d4',
		  ),
		  array(
			'import_file_name'           => 'Home 21 Coaching Service',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-4/demo-41.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-4/redux-21.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d4',
		  ),
		  array(
			'import_file_name'           => 'Home 22 Codebase IDE',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-4/demo-41.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-4/redux-22.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d4',
		  ),
		  array(
			'import_file_name'           => 'Home 23 Fintech',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-4/demo-41.xml',   
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/d1/wp-content/uploads/2023/09/home-8-min.png',
			'import_redux'               => array(
				array(
				'file_url'   => 'https://themepanthers.com/nioland/demo-content/demo-4/redux-23.json',
				'option_name' => 'nioland_theme_mod',
				),
			  ),
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/d4',
		  ),
		  // home 19 to 23 End
		  // Inner Pages Start
		  array(
			'import_file_name'           => 'Nioland All Inner Pages - About Us , Pricing  , Features , Contact Us , Shop , Jobs , Testimonil , Blog etc...',
			'import_file_url'            => 'https://themepanthers.com/nioland/demo-content/demo-inner/demo-all.xml',  
			'import_widget_file_url'     => 'https://themepanthers.com/nioland/demo-content/demo-inner/widgets-inner.wie',  
			'import_preview_image_url'     => 'https://themepanthers.com/nioland/demo-content/demo-inner/screenshot.jpeg',
			'import_notice'              => __( 'Please keep patients while importing sample data.', 'nioland' ),
			'preview_url'                => 'https://themepanthers.com/nioland/pages/',
		  ),
		  // Inner Pages end
	);
}
add_filter( 'merlin_import_files', 'prefix_merlin_import_files' );

 

/**
 * Execute custom code after the whole import has finished.
 */
function prefix_merlin_after_import_setup() { 
	 

  $selected_import = intval( $_POST['selected_index'] ); 

	// Assign menus to their locations.
	$top_menu = get_term_by('name', 'Primary Menu', 'nav_menu');
	set_theme_mod('nav_menu_locations', array(
		'primary' => $top_menu->term_id,
	));

	// Set Front page
	if($selected_import == 0){
		$page = get_page_by_title('Home Analytics'); 
	}
	elseif($selected_import == 1){
		$page = get_page_by_title('Home 2 Business Expense Tracker');
	}
	elseif($selected_import == 2){
		$page = get_page_by_title('Home 3 Business Expense');
	}
	elseif($selected_import == 3){
		$page = get_page_by_title('Home 4 Business Management');
	}
	elseif($selected_import == 4){
		$page = get_page_by_title('Home 5 Language Learning');
	}
	elseif($selected_import == 5){
		$page = get_page_by_title('Home 6  Project Manage');
	}
	elseif($selected_import == 6){
		$page = get_page_by_title('Home 7 Help Desk');
	}
	elseif($selected_import == 7){
		$page = get_page_by_title('Home 8 Green Tech');
	}
	elseif($selected_import == 8){
		$page = get_page_by_title('Home 9 Kids Course Startup');
	}
	elseif($selected_import == 9){
		$page = get_page_by_title('Home 10 Live Chat App Software');
	}
	elseif($selected_import == 10){
		$page = get_page_by_title('Home 11 Digital Business SAAS');
	}
	elseif($selected_import == 11){
		$page = get_page_by_title('Home 12 Business Subscription');
	}
	elseif($selected_import == 12){
		$page = get_page_by_title('Home 13 Project Management');
	}
	elseif($selected_import == 13){
		$page = get_page_by_title('Home Business Analytics');
	}
	elseif($selected_import == 14){
		$page = get_page_by_title('Home 15 Business Consulting');
	}
	elseif($selected_import == 15){
		$page = get_page_by_title('Home 16 Podcast App');
	}
	elseif($selected_import == 16){
		$page = get_page_by_title('Home 17 Collaboration tool');
	}
	elseif($selected_import == 17){
		$page = get_page_by_title('Home 18 Business Solutions');
	}
	elseif($selected_import == 18){
		$page = get_page_by_title('Home 19 Crypto Profile');
	}
	elseif($selected_import == 19){
		$page = get_page_by_title('Home 20 Data-driven Business');
	}
	elseif($selected_import == 20){
		$page = get_page_by_title('Home 21 Coaching Service');
	}
	elseif($selected_import == 21){
		$page = get_page_by_title('Home 22 Codebase IDE');
	}
	elseif($selected_import == 22){
		$page = get_page_by_title('Home 23 Fintech');
	} 
	update_option('page_on_front', $page->ID);
	update_option('show_on_front', 'page'); 
	$blogpage = get_page_by_title('Blog'); 
	update_option('page_for_posts', $blogpage->ID);
}
  
add_action( 'merlin_after_all_import', 'prefix_merlin_after_import_setup' );
add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );
add_action('init', 'do_output_buffer'); function do_output_buffer() { ob_start(); }

if( ! function_exists('merlin_filesystem') ) {
	/**
	 * [fixkar_filesystem description]
	 * @return [type] [description]
	 */
	function merlin_filesystem() {
		if( ! function_exists('require_filesystem_credentials')) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		// you can safely run request_filesystem_credentials() without any issues and don't need to worry about passing in a URL /
		$creds = request_filesystem_credentials(esc_url(home_url('/')), '', false, false, array());

		// initialize the API /
		if ( ! WP_Filesystem($creds) ) {
			// any problems and we exit /
			return false;
		}	

		global $wp_filesystem;
		// do our file manipulations below /

		return $wp_filesystem;
	}
}

?>
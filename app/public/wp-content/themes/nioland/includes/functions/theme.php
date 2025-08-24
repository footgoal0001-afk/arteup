<?php
/*
** ============================== 
**  Nioland Theme main file
** ==============================
*/

add_action('wp_enqueue_scripts', 'nioland_enqueue_scripts_before_install_plugin');
add_action('admin_enqueue_scripts', 'nioland_cat_meta_postbox_css');
add_action('after_setup_theme',  'nioland_setup');
add_action('widgets_init',   'nioland_register_sidebar');
/*
========================
Helper function to retrieve Redux options
========================
*/
function get_nioland_option($option_key, $default = '') {
    global $nioland_theme_mod; 
    if (isset($nioland_theme_mod[$option_key])) {
        return $nioland_theme_mod[$option_key];
    }  
    return $default;
}
 

/*
========================
includeslude  file
========================
*/

// WP Bootstrap Navwalker
require_once get_template_directory() . "/includes/admin/dashboard/pluigns/class-tgm-plugin-activation.php";
require_once get_template_directory() . "/includes/admin/dashboard/pluigns/list-plugins.php";
require_once get_template_directory() . "/includes/admin/dashboard/menu/menu-option.php"; 
require_once get_template_directory() . '/includes/admin/dashboard/class-dashboard.php';

require_once get_template_directory() . '/includes/lib/Nioland_navwalker.php';
// Plugin activation
 
require_once get_template_directory() . '/includes/functions/functions.php';
// Redux
if(class_exists('Redux')){
    require_once get_template_directory() . '/includes/admin/options/config.php';
    require_once get_template_directory() . '/includes/admin/options/inline-functions.php';
    require_once get_template_directory() . '/includes/admin/options/typography-css.php';
}
// OCDI_Plugin
 
// Theme Custom Extension
require_once get_template_directory() . '/template-parts/headers/default-header.php';   
require_once get_template_directory() . '/template-parts/footer/default-footer.php'; 
  
require_once get_template_directory() . '/includes/functions/layout.php';
require_once get_template_directory() . '/includes/functions/classes.php';
require_once get_template_directory() . '/includes/functions/extra/breadcrumbs.php';
require_once get_template_directory() . '/includes/functions/extra/comments.php';
require_once get_template_directory() . '/includes/functions/extra/nav.php';
require_once get_template_directory() . '/template-parts/page-header/default-page-header.php';
require_once get_template_directory() . '/template-parts/page-header/blog-page-header.php'; 
require_once get_template_directory() . '/template-parts/page-header/page-header.php';
require_once get_template_directory() . '/template-parts/blog-functions.php';
require_once get_template_directory() . '/template-parts/related-posts.php';
 
// Header
require_once get_template_directory() . '/template-parts/headers/mobile-menu.php';
require_once get_template_directory() . '/template-parts/headers/option-panel.php';
// Job Manager
if(class_exists('wp_job_manager')):  
    require_once get_template_directory() . '/job_manager/job-custom/job-custom.php';  
    require_once get_template_directory() . '/template-parts/page-header/page-header-for-jobs.php';
    require_once get_template_directory() . '/template-parts/page-header/page-header-for-jobs-single.php';
endif;
 // Merlin demo import.
 require_once get_template_directory() . '/demo-import/class-merlin.php';
 require_once get_template_directory() . '/demo-import/merlin-config.php';

 require_once get_template_directory() . '/demo-import/merlin-filters.php';
/*
==========================================
Metabox admin styles
==========================================
*/
function nioland_cat_meta_postbox_css(){
    wp_enqueue_style('meta-box-css', get_template_directory_uri().'/assets/css/metabox.css' );
} 
/*
==========================================
Font Loading
==========================================
*/
function nioland_fonts_url() {
    $font_url = '';
    $PlusJakartaSans = _x( 'on', 'Lato font: on or off', 'nioland' );
    /* Translators: If there are characters in your language that are not
    * supported by Open Sans, translate this to 'off'. Do not translate
    * into your own language.
    *
    *$Roboto = _x( 'on', 'Roboto font: on or off', 'nioland' );
    */
    if ( 'off' !== $PlusJakartaSans) {
        $font_families = array();
        if ( 'off' !== $PlusJakartaSans ) {
            $font_families[] = 'Plus Jakarta Sans:300,300i,400,400i,700,700i,800,800i';
        }
        
    $query_args = array(
        'family' => urlencode( implode( '|', $font_families ) ),
        'subset' => urlencode( 'latin,latin-ext' ),
    );
    $fonts_url = add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
    }
    return esc_url_raw( $fonts_url );
}
/*
** ============================== 
** Register and enqueue styles
** ============================== 
*/
function nioland_enqueue_scripts_before_install_plugin(){
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/plugins/bootstrap.min.css', array() , '5.0.0', 'all');
    wp_enqueue_style('nioland-style', get_template_directory_uri().'/style.css' , array() , time() , 'all');  
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/plugins/font-awesome.min.css', array() , '1.0.0', 'all');
    wp_enqueue_style('niolandicons', get_template_directory_uri() . '/assets/fonts/nioland/style.css', array() , '1.0.0', 'all');
    wp_enqueue_style('nioland-fonts', nioland_fonts_url(), array(), null );
    wp_enqueue_style('nioland-meta-box', get_template_directory_uri().'/assets/css/metabox.css' , array() , '1.0.0' , 'all');
    wp_enqueue_style('nioland-main-style', get_template_directory_uri().'/assets/css/theme.css' , array() , time() , 'all');  
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/js/plugins/bootstrap.bundle.min.js', array('jquery') , '5.0.0', true);
    wp_enqueue_script('nioland-theme', get_template_directory_uri() . '/assets/js/theme.js', array('jquery') , '1.0.0', true);
    
    if(is_singular() && comments_open() && get_option('thread_comments')):
        wp_enqueue_script('comment-reply');
    endif;
}  
/*
==========================================
add_theme_support
==========================================
*/
function nioland_setup(){
if(!isset($content_width))
    $content_width = 840;
/*---------- Make theme available for translation-----------*/
    load_theme_textdomain('nioland', get_template_directory() . '/lang');
/*----------Add Theme Support-----------*/
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form'
    ));
    add_theme_support('title-tag');
    add_theme_support('post_format', ['aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat']);
    add_theme_support('automatic-feed-links');
/*----------woocommerce Theme Support-----------*/ 
    add_theme_support( 'woocommerce');
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
/*----------editor-style-----------*/
    add_editor_style('assets/css/editor-style.css');
/*----------register_nav_menus-----------*/
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'nioland') , 
    ));
}
/*
==========================================
Register widgetized area and update sidebar with default widgets.
==========================================
*/
function nioland_register_sidebar(){
    $sidebars = array(
        'sidebar-blog' => esc_html__('Blog Sidebar', 'nioland') ,
        'page-sidebar' => esc_html__('Page Sidebar', 'nioland') ,
        'shop-sidebar' => esc_html__('Shop Sidebar', 'nioland') ,
        'shop-single-sidebar'  => esc_html__('Shop Single Sidebar', 'nioland') ,
        'job-sidebar' => esc_html__('Job Sidebar', 'nioland') ,
    );
    // Register sidebars
    foreach ($sidebars as $id => $name){
        register_sidebar(
            array(
                'name' => $name,
                'id' => $id,
                'description' => esc_html__('Add widgets here in order to display on pages', 'nioland') ,
                'before_widget' => '<div class="sidebar-widget mb-50"><div id="%1$s" class="widget widget_box  %2$s">',
                'after_widget' => '</div> </div>',
                'before_title' => '<h4 class="widget-title">',
                'after_title' => '</h4>',
            )
        );
    }
} 
 
/*
==========================================
Woocommece File
==========================================
*/
require_once get_template_directory() . '/includes/woocommerce/action.php';
require_once get_template_directory() . '/includes/woocommerce/card.php';
/*
==========================================
Disable Elementor Boarding
==========================================
*/
add_action('init', 'nioland_disable_elementor_onboarding_redirect');
function nioland_disable_elementor_onboarding_redirect() {
    delete_transient( 'elementor_activation_redirect' );
}

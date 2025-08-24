<?php
/**
 * Created by PhpStorm.
 * User: chinhbeo
 * Date: 5/14/15
 * Time: 9:29 AM
 */

/* VARIABLE DEFINITIONS ================================================== */
if (!defined('RIT_TEMPLATE_PATH')) {
    define('RIT_TEMPLATE_PATH', get_template_directory());
}
if (!defined('RIT_INCLUDES_PATH')) {
    define('RIT_INCLUDES_PATH', RIT_TEMPLATE_PATH . '/included');
}
if (!defined('RIT_LOCAL_PATH')) {
    define('RIT_LOCAL_PATH', get_template_directory_uri());
}

/**
 * Include the TGM_Plugin_Activation class.
 */
require get_template_directory() . '/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'my_theme_register_required_plugins' );

/**
 * Register the required plugins for this theme.
 *
 * In this example, we register two plugins - one included with the TGMPA library
 * and one from the .org repo.
 *
 * The variable passed to tgmpa_register_plugins() should be an array of plugin
 * arrays.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */
function my_theme_register_required_plugins()
{
    /*
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $plugins = array(

        // This is an example of how to include a plugin pre-packaged with a theme.
        array(
            'name' => 'RIT Core', // The plugin name.
            'slug' => 'rit-core', // The plugin slug (typically the folder name).
            'source' => get_template_directory() . '/lib/plugin/rit-core.zip', // The plugin source.
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '2.0.5', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Revolution Slider', // The plugin name.
            'slug' => 'revolution-slider', // The plugin slug (typically the folder name).
            'source' => get_template_directory() . '/lib/plugin/revslider.zip', // The plugin source.
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Visual Composer', // The plugin name.
            'slug' => 'visual-composer', // The plugin slug (typically the folder name).
            'source' => get_template_directory() . '/lib/plugin/js_composer.zip', // The plugin source.
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'WooCommerce', // The plugin name.
            'slug' => 'woocommerce', // The plugin slug (typically the folder name).
            'source' => get_template_directory() . '/lib/plugin/woocommerce.zip', // The plugin source.
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Mega Menu', // The plugin name.
            'slug' => 'megamenu', // The plugin slug (typically the folder name).
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Breadcrumb NavXT', // The plugin name.
            'slug' => 'breadcrumb-navxt', // The plugin slug (typically the folder name).
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Contact Form 7', // The plugin name.
            'slug' => 'contact-form-7', // The plugin slug (typically the folder name).
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        ),

        array(
            'name' => 'Meta Box', // The plugin name.
            'slug' => 'meta-box', // The plugin slug (typically the folder name).
            'required' => true, // If false, the plugin is only 'recommended' instead of required.
            'version' => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
            'force_activation' => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
            'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
            'external_url' => '', // If set, overrides default API URL and points to an external URL.
        )
    );

    /*
     * Array of configuration settings. Amend each line as needed.
     *
     * TGMPA will start providing localized text strings soon. If you already have translations of our standard
     * strings available, please help us make TGMPA even better by giving us access to these translations or by
     * sending in a pull-request with .po file(s) with the translations.
     *
     * Only uncomment the strings in the config array if you want to customize the strings.
     *
     * Some of the strings are wrapped in a sprintf(), so see the comments at the
     * end of each line for what each argument will be.
     */
    $config = array(
        'id' => 'tgmpa',                 // Unique ID for hashing notices for multiple instances of TGMPA.
        'default_path' => '',                      // Default absolute path to pre-packaged plugins.
        'menu' => 'tgmpa-install-plugins', // Menu slug.
        'parent_slug' => 'themes.php',            // Parent menu slug.
        'capability' => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
        'has_notices' => true,                    // Show admin notices or not.
        'dismissable' => true,                    // If false, a user cannot dismiss the nag message.
        'dismiss_msg' => '',                      // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,                   // Automatically activate plugins after installation or not.
        'message' => '',                      // Message to output right before the plugins table.
        'strings' => array(
            'page_title' => esc_html(__('Install Required Plugins', 'ri-charitable')),
            'menu_title' => esc_html(__('Install Plugins', 'ri-charitable')),
            'installing' => esc_html(__('Installing Plugin: %s', 'ri-charitable')), // %s = plugin name.
            'oops' => esc_html(__('Something went wrong with the plugin API.', 'ri-charitable')),
            'notice_can_install_required' => _n_noop(
                'This theme requires the following plugin: %1$s.',
                'This theme requires the following plugins: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_can_install_recommended' => _n_noop(
                'This theme recommends the following plugin: %1$s.',
                'This theme recommends the following plugins: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_cannot_install' => _n_noop(
                'Sorry, but you do not have the correct permissions to install the %1$s plugin.',
                'Sorry, but you do not have the correct permissions to install the %1$s plugins.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_ask_to_update' => _n_noop(
                'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.',
                'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_ask_to_update_maybe' => _n_noop(
                'There is an update available for: %1$s.',
                'There are updates available for the following plugins: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_cannot_update' => _n_noop(
                'Sorry, but you do not have the correct permissions to update the %1$s plugin.',
                'Sorry, but you do not have the correct permissions to update the %1$s plugins.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_can_activate_required' => _n_noop(
                'The following required plugin is currently inactive: %1$s.',
                'The following required plugins are currently inactive: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_can_activate_recommended' => _n_noop(
                'The following recommended plugin is currently inactive: %1$s.',
                'The following recommended plugins are currently inactive: %1$s.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'notice_cannot_activate' => _n_noop(
                'Sorry, but you do not have the correct permissions to activate the %1$s plugin.',
                'Sorry, but you do not have the correct permissions to activate the %1$s plugins.',
                'ri-charitable'
            ), // %1$s = plugin name(s).
            'install_link' => _n_noop(
                'Begin installing plugin',
                'Begin installing plugins',
                'ri-charitable'
            ),
            'update_link' => _n_noop(
                'Begin updating plugin',
                'Begin updating plugins',
                'ri-charitable'
            ),
            'activate_link' => _n_noop(
                'Begin activating plugin',
                'Begin activating plugins',
                'ri-charitable'
            ),
            'return' => esc_html(__('Return to Required Plugins Installer', 'ri-charitable')),
            'plugin_activated' => esc_html(__('Plugin activated successfully.', 'ri-charitable')),
            'activated_successfully' => esc_html(__('The following plugin was activated successfully:', 'ri-charitable')),
            'plugin_already_active' => esc_html(__('No action taken. Plugin %1$s was already active.', 'ri-charitable')),  // %1$s = plugin name(s).
            'plugin_needs_higher_version' => esc_html(__('Plugin not activated. A higher version of %s is needed for this theme. Please update the plugin.', 'ri-charitable')),  // %1$s = plugin name(s).
            'complete' => esc_html(__('All plugins installed and activated successfully. %1$s', 'ri-charitable')), // %s = dashboard link.
            'contact_admin' => esc_html(__('Please contact the administrator of this site for help.', 'tgmpa')),

            'nag_type' => 'updated', // Determines admin notice type - can only be 'updated', 'update-nag' or 'error'.
        )
    );

    tgmpa($plugins, $config);

}

// Function For RIT Theme
// Customize
require get_template_directory() . '/included/customize/customize.php';
require get_template_directory() . '/included/customize/customize-style.php';

// Custom Param Visual
require get_template_directory() . '/vc_templates/custom_param.php';

// Include Widgets
require get_template_directory() . '/included/widgets/recent-post.php';

// Author Link Social
if(!function_exists('rit_charitable_social_author')){
    function rit_charitable_social_author($contactmethods)
    {

        $contactmethods['twitter'] = esc_html__('Twitter Username', 'ri-charitable');
        $contactmethods['facebook'] = esc_html__('Facebook Username', 'ri-charitable');
        $contactmethods['google'] = esc_html__('Google Plus Username', 'ri-charitable');
        $contactmethods['tumblr'] = esc_html__('Tumblr Username', 'ri-charitable');
        $contactmethods['instagram'] = esc_html__('Instagram Username', 'ri-charitable');
        $contactmethods['pinterest'] = esc_html__('Pinterest Username', 'ri-charitable');

        return $contactmethods;
    }
}

add_filter('user_contactmethods', 'rit_charitable_social_author', 10, 1);


// Substring
if (!function_exists('rit_substring')) {
    function rit_substring($string, $number, $sub = '')
    {
        if (strlen($string) <= $number) {
            return $string;
        } else {
            $new_string = substr($string, 0, $number);
            return $new_string . $sub;
        }
    }
}

// Sub String Content
if (!function_exists('rit_charitable_content')) {
    function rit_charitable_content($limit)
    {
        $content = explode(' ', get_the_content(), $limit);
        if (count($content) >= $limit) {
            array_pop($content);
            $content = implode(" ", $content) . '...';
        } else {
            $content = implode(" ", $content) . '';
        }
        $content = preg_replace('/\[.+\]/', '', $content);
        $content = apply_filters('the_content', $content);
        $content = str_replace(']]>', ']]&gt;', $content);
        return $content;
    }
}

// Sub String excerpt
if (!function_exists('rit_charitable_excerpt')) {
    function rit_charitable_excerpt($limit)
    {
        $content = explode(' ', get_the_excerpt(), $limit);
        if (count($content) >= $limit) {
            array_pop($content);
            $content = implode(" ", $content) . '...';
        } else {
            $content = implode(" ", $content) . '';
        }
        $content = preg_replace('/\[.+\]/', '', $content);
        $content = apply_filters('the_excerpt', $content);
        $content = str_replace(']]>', ']]&gt;', $content);
        return $content;
    }
}

// List Sidebar
if (!function_exists('rit_charitable_sidebar')) {
    function rit_charitable_sidebar()
    {
        global $wp_registered_sidebars;

        $sidebar_options = array();

        foreach ($wp_registered_sidebars as $sidebar) {
            $sidebar_options[$sidebar['id']] = $sidebar['name'];
        }

        return $sidebar_options;
    }
}

// Merge google font
if(!function_exists('ri_merge_google_font')){
    function ri_merge_google_font($font_array){
        $fonts = array();

        foreach($font_array as $font){

            if(!isset($fonts[ $font['family'] ])){

                $fonts[$font['family']] = $font;

            }else{
                $fonts[$font['family']]['variants'] = array_merge($fonts[$font['family']]['variants'], $font['variants']);
                $fonts[$font['family']]['subsets'] = array_merge($fonts[$font['family']]['subsets'], $font['subsets']);
            }
        }
        return $fonts;
    }
}

// Get link google font
if(!function_exists('ri_create_google_font_url')){
    function ri_create_google_font_url($font_array){

        if(count($font_array) > 0 ){

            $font_array = ri_merge_google_font($font_array);

            $base_url = '';
            $font_familys = array();
            $subsets = array();

            foreach ($font_array as $font) {
                if(isset($font['family'])){
                    $font_familys[] = str_replace(' ', '+', $font['family']) . ':' . implode(',', array_unique($font['variants']));
                    $subsets = array_merge($subsets, array_unique($font['subsets']));
                }
            }
            if(count($font_familys) > 0){
                $base_url .= implode('|', $font_familys);
            }
            if(count($subsets) > 0){
                $base_url .= '&subset=' . implode(',', $subsets);
            }
            if($base_url != ''){
                return '//fonts.googleapis.com/css?family=' . $base_url;
            }
        }
        return null;
    }
}

// Category
if (!function_exists('rit_charitable_get_category')) {
    function rit_charitable_get_category($separator)
    {
        $first_time = 1;
        foreach ((get_the_category()) as $category) {
            if ($first_time == 1) {
                echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" title="' . sprintf(esc_html(__("View all posts in %s", "ri-charitable")), esc_html($category->name)) . '" ' . '>' . esc_html($category->name) . '</a>';
                $first_time = 0;
            } else {
                echo $separator . '<a href="' . esc_url(get_category_link($category->term_id)) . '" title="' . sprintf(esc_html(__("View all posts in %s", "ri-charitable")), esc_html($category->name)) . '" ' . '>' . esc_html($category->name) . '</a>';
            }
        }
    }
}

// Random ID
if(!function_exists('rit_random_ID')){
    function rit_random_ID(){
        return uniqid();
    }
}

// Get Comment
if(!function_exists('ri_charitable_post_pass')){
    function ri_charitable_post_pass(){
        global $post;
        return $post->post_password;
    }
}

// Get Comment
if(!function_exists('ri_charitable_comment_status')){
    function ri_charitable_comment_status(){
        global $post;
        return $post->comment_status;
    }
}


// Conver Color
if(!function_exists('ri_charitable_hex2rgba')){
    /* Convert hexdec color string to rgb(a) string */

    function ri_charitable_hex2rgba($hex) {

        $hex = str_replace("#", "", $hex);

        if(strlen($hex) == 3) {
            $r = hexdec(substr($hex,0,1).substr($hex,0,1));
            $g = hexdec(substr($hex,1,1).substr($hex,1,1));
            $b = hexdec(substr($hex,2,1).substr($hex,2,1));
        } else {
            $r = hexdec(substr($hex,0,2));
            $g = hexdec(substr($hex,2,2));
            $b = hexdec(substr($hex,4,2));
        }
        $rgb = array($r, $g, $b);
        //return implode(",", $rgb); // returns the rgb values separated by commas
        return $rgb; // returns an array with the rgb values
    }
}


// -------------------- Register Sidebar --------------------- //
if (function_exists('register_sidebar')) {
    register_sidebar(array(
        'name' => esc_html__('Sidebar 1', 'ri-charitable'),
        'id' => 'sidebar-1',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar 1.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Sidebar 2','ri-charitable'),
        'id' => 'sidebar-2',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar 2.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Footer 1','ri-charitable'),
        'id' => 'footer-1',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar footer 1.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget first %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Footer 2', 'ri-charitable'),
        'id' => 'footer-2',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar footer 2.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Footer 3','ri-charitable'),
        'id' => 'footer-3',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar footer 3.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget last %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Footer 4','ri-charitable'),
        'id' => 'footer-4',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar footer 4.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget last %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Newsletter Footer','ri-charitable'),
        'id' => 'newsletter-footer',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar newsletter.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget last %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Charitable Shop Widget', 'ri-charitable'),
        'id' => 'shop-widget',
        'description'   => esc_html(__( 'Add widgets here to appear in your sidebar shop.', 'ri-charitable' )),
        'before_widget' => '<div id="%1$s" class="widget last %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}

// Woo Function
// Set Product Column
if(!function_exists('ri_charitable_columns_product')){
    add_filter('loop_shop_columns', 'ri_charitable_columns_product');
    function ri_charitable_columns_product() {
        global $woocommerce;

        // Default Value also used for categories and sub_categories
        $columns = 3;

        $rit_woo_layout = get_theme_mod('rit_woo_layout', 'left-sidebar');
        if(isset($_GET['woo_layout'])){
            $rit_woo_layout = $_GET['woo_layout'];
        }
        if($rit_woo_layout == 'no-sidebar'){
            $columns = 4;
        }

        return $columns;
    }
}

// Set Product Column for related
if(!function_exists('ri_charitable_related_products_args')){
    add_filter( 'woocommerce_output_related_products_args', 'ri_charitable_related_products_args' );
    function ri_charitable_related_products_args( $args ) {
        $args['posts_per_page'] = 3; // 4 related products
        $args['columns'] = 3; // arranged in 2 columns
        return $args;
    }
}

// Set Product Column for upsells
if ( ! function_exists( 'ri_charitable_output_upsells' ) ) {
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
    add_action( 'woocommerce_after_single_product_summary', 'ri_charitable_output_upsells', 15 );
    function ri_charitable_output_upsells() {
        woocommerce_upsell_display( 3,3 ); // Display 3 products in rows of 3
    }
}

// Disable WooCommerce's Default Stylesheets
if(!function_exists('ri_charitable_disable_woocommerce_default_css')){
    function ri_charitable_disable_woocommerce_default_css( $styles ) {

        // Disable the stylesheets below via unset():
        unset( $styles['woocommerce-layout'] );  // Styling of buttons, dropdowns, etc.

        return $styles;
    }
    add_action('woocommerce_enqueue_styles', '__return_empty_array');
}


// Add a custom stylesheet to replace woocommerce.css
if(!function_exists('ri_charitable_woocommerce_custom_css')){
    function ri_charitable_woocommerce_custom_css() {
        // Custom CSS file located in [Theme]/woocommerce/woocommerce.css
        wp_enqueue_style('woocommerce-custom', get_template_directory_uri() . '/assets/css/woocommerce-layout.css');
        wp_enqueue_style('rit-style-woo', get_template_directory_uri() . '/assets/css/woocommerce.css');
    }
    add_action('wp_enqueue_scripts', 'ri_charitable_woocommerce_custom_css', 15);
}

// Woo Breadcrumb. It overide of WooCommerce
if(class_exists( 'WooCommerce' )) {
    if (!function_exists('woocommerce_breadcrumb')) {

        /**
         * Output the WooCommerce Breadcrumb.
         *
         * @param array $args
         */

        if (get_theme_mod('rit_disible_breadcrumb', '1')) {
            function woocommerce_breadcrumb($args = array())
            {
                $args = wp_parse_args($args, apply_filters('woocommerce_breadcrumb_defaults', array(
                    'delimiter' => '<i class="fa fa-long-arrow-right"></i>',
                    'wrap_before' => '<nav class="woocommerce-breadcrumb" ' . (is_single() ? 'itemprop="breadcrumb"' : '') . '>',
                    'wrap_after' => '</nav>',
                    'before' => '',
                    'after' => '',
                    'home' => _x('Home', 'breadcrumb', 'ri-charitable')
                )));

                $breadcrumbs = new WC_Breadcrumb();

                if ($args['home']) {
                    $breadcrumbs->add_crumb($args['home'], apply_filters('woocommerce_breadcrumb_home_url', home_url()));
                }

                $args['breadcrumb'] = $breadcrumbs->generate();

                wc_get_template('global/breadcrumb.php', $args);
            }
        }
    }
}

if(class_exists( 'WooCommerce' )) {
    if (!function_exists('rit_charitable_widget_product')) {
        function rit_charitable_widget_product(){
            global $product;
            $html = '';
            $html .= '<li>';
            $html .= '<div class="image"><a href="'. esc_url( get_permalink( $product->id ) ) .'" title="'. esc_attr( $product->get_title() ) .'">'. wp_kses($product->get_image(), array('img'=>array('class'=>array(),'width'=>array(),'height'=>array(),'sizes'=>array(),'srcset'=>array(),'alt'=>array(),'src'=>array()))) .'</a></div>';
            $html .= '<div class="info"><a href="'. esc_url( get_permalink( $product->id ) ) .'" title="'. esc_attr( $product->get_title() ) .'">';
            $html .= '<span class="product-title">'. esc_html($product->get_title()) .'</span>';
            $html .= '</a>';
            if ( ! empty( $show_rating ) ) :
            $html .= $product->get_rating_html();
            endif;
            $html .= $product->get_price_html();
            $html .= '</div></li>';
            return $html;
        }
    }
}

// Check Is Mobile
if(!function_exists('rit_charitable_isMobile')){
    function rit_charitable_isMobile() {
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }
}

/* COMMENTS
	================================================== */
if (!function_exists('rit_charitable_custom_comments')) {
    function rit_charitable_custom_comments($comment, $args, $depth) {
        $GLOBALS['comment'] = $comment;
        $GLOBALS['comment_depth'] = $depth;
        ?>
        <li id="comment-<?php comment_ID() ?>" <?php comment_class('clearfix') ?>>
        <div class="comment-wrap clearfix">
            <div class="comment-avatar">
                <?php if(function_exists('get_avatar')) { echo wp_kses(get_avatar($comment, '50'), array('img'=>array('class'=>array(),'width'=>array(),'height'=>array(),'alt'=>array(),'src'=>array()))); } ?>
            </div>
            <div class="comment-content">
                <div class="comment-meta">
                    <?php
                    printf('<h6 class="comment-author">%1$s</h6>',
                        get_comment_author_link()
                    );
                    echo '<span class="comment-date">'.esc_html(get_comment_date( 'M, j, Y', get_comment_ID() )).'</span>';
                    ?>
                </div>
                <?php if ($comment->comment_approved == '0') wp_kses(__("\t\t\t\t\t<span class='unapproved'>". esc_html__('Your comment is awaiting moderation.', 'ri-charitable') ."</span>\n", 'ri-charitable'), array('span'=>array('class'=>array()))); ?>
                <div class="comment-body">
                    <?php comment_text() ?>
                </div>
                <div class="comment-meta-actions">
                    <?php
                    edit_comment_link(esc_html(__('Edit', 'ri-charitable')), '<span class="edit-link">', '</span>');
                    ?>
                    <?php if($args['type'] == 'all' || get_comment_type() == 'comment') :
                        comment_reply_link(array_merge($args, array(
                            'reply_text' => esc_html(__('Reply','ri-charitable')),
                            'login_text' => esc_html(__('Log in to reply.','ri-charitable')),
                            'depth' => $depth,
                            'before' => '<span class="comment-reply">',
                            'after' => '</span>'
                        )));
                    endif; ?>
                </div>
            </div>
        </div>
    <?php }
} // end rit_charitable_custom_comments

// Custom callback to list pings
function custom_pings($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
<li id="comment-<?php comment_ID() ?>" <?php comment_class() ?>>
    <div class="comment-author"><?php printf(esc_html(__('By %1$s on %2$s at %3$s', 'ri-charitable')),
            get_comment_author_link(),
            get_comment_date(),
            get_comment_time() );
        edit_comment_link(esc_html(__('Edit', 'ri-charitable')), ' <span class="meta-sep">|</span> <span class="edit-link">', '</span>'); ?></div>
    <?php if ($comment->comment_approved == '0') wp_kses(__('\t\t\t\t\t<span class="unapproved">'. esc_html__('Your trackback is awaiting moderation.', 'ri-charitable') .'</span>\n', 'ri-charitable'), array('class'=>array('span'=>array()))); ?>
    <div class="comment-content">
        <?php comment_text() ?>
    </div>
<?php } // end custom_pings

add_filter('widget_text', 'do_shortcode');
add_theme_support("custom-header", array('default-image' => ''));
add_theme_support("custom-background", array('default-image' => ''));

// Add Edit Style
function my_theme_add_editor_styles() {
    add_editor_style( 'css/editor-style.css' );
}
add_action( 'admin_init', 'my_theme_add_editor_styles' );
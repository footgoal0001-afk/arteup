<?php
/*
 ** ==============================
 ** Dashboard
 ** ==============================
 */

class Theme_Admin_Panel{
 
    public function __construct()
    {
        add_action("admin_menu", [$this, "add_admin_menu"]);
 
        add_action("admin_init", [$this, "register_settings"]);
        add_action( 'admin_notices', [$this,'display_admin_notice']); 
        add_action('template_redirect', [$this , 'check_maintenance_mode']);
        add_action('wp_enqueue_scripts', [$this , 'nioland_maintanance_scripts']); 
        add_action(
            "admin_notices",
            [$this, "display_header_admin_notice"],
            110
        );
        // Add styles and scripts for the admin panel
        add_action("admin_enqueue_scripts", [$this, "nioland_admin_scripts"]);  
    }
 
    public function add_admin_menu()
    {
        // Add a top-level menu item with a specific position
        add_menu_page(
            "Nioland", // Page title
            "Nioland", // Menu title
            "manage_options", // Capability required to access the menu item
            "nioland", // Menu slug
            [$this, "render_page"], // Callback function to render the page
            "dashicons-admin-settings", // Icon for the menu item
            2
        );
        // Add subpages
        add_submenu_page(
            "nioland",
            "Welcome",
            "Welcome",
            "manage_options",
            "nioland",
            [$this, "render_page"],
            0
        );  
    }
    public function enqueue_admin_scripts()
    {
        $screen = get_current_screen();
        if (
            $screen->id === "toplevel_page_nioland" ||
            $screen->id === "theme_page_theme-system-status" ||
            $screen->id === "theme_page_theme-options" ||
            $screen->id === "theme_page_theme-plugins"
        ) {
            // Enqueue your CSS and JS files here for styling and functionality of the admin panel
            wp_enqueue_style(
                "admin-panel-style",
                get_template_directory_uri() . "/admin-panel.css"
            );
            wp_enqueue_script(
                "admin-panel-script",
                get_template_directory_uri() . "/admin-panel.js",
                ["jquery"],
                "1.0",
                true
            );
        }
    }
    public function add_single_tabs($tab_activate)
    {
        $navtabs["main"] = [
            "title" => esc_html__("Welcome", "nioland"),
            "link" => "admin.php?page=nioland",
        ];
        $navtabs["plugin"] = [
            "title" => esc_html__("Install Plugins", "nioland"),
            "link" => "themes.php?page=install-required-plugins",
        ];
        if (class_exists("merlin")) {
            $navtabs["oneclick"] = [
                "title" => esc_html__("Import Demo Content", "nioland"),
                "link" => "admin.php?page=demo-import&step=content",
            ];
        }
        $navtabs["menus"] = [
            "title" => esc_html__("Menu", "nioland"),
            "link" => "nav-menus.php",
        ];
        $navtabs["widgets"] = [
            "title" => esc_html__("Widgets", "nioland"),
            "link" => "widgets.php",
        ];
        if (class_exists("Nioland_Addons")) {
            $navtabs["header"] = [
                "title" => esc_html__("Create Header", "nioland"),
                "link" => "edit.php?post_type=header",
            ];
            $navtabs["footer"] = [
                "title" => esc_html__("Create Footer", "nioland"),
                "link" => "edit.php?post_type=footer",
            ];
            $navtabs["megamenu"] = [
                "title" => esc_html__("Create Megamenu", "nioland"),
                "link" => "edit.php?post_type=mega_menu",
            ];
            $navtabs["themeoptions"] = [
                "title" => esc_html__("Theme Options", "nioland"),
                "link" => "admin.php?page=nioland-theme-options",
            ];
        } 
        ?>
            <div class="nav-tab-wrapper admin_dashboad">
            <?php foreach ($navtabs as $key => $tab) {
                    if ($tab_activate == $key){ ?>
                    <span class="nav-tab nav-tab-active"><?php echo sprintf(__("%s", "nioland") , $tab["title"]); ?></span>
                   <?php }else{ ?>
                    <a href="<?php echo esc_url($tab["link"]); ?>" class="nav-tab"><?php echo sprintf(__("%s", "nioland") , $tab["title"]); ?></a>
                    <?php
                    }
                } ?>

            </div>
		<?php
    }
    public function render_page()
    {
        $this->add_single_tabs("main");
      
        require_once get_template_directory() .
            "/includes/admin/dashboard/welcome/welcome.php";
    }
    
    public function check_maintenance_mode() { 
        $enable_maintenance =  get_nioland_option('enable_maintenance');
        if ( $enable_maintenance == true && !current_user_can('manage_options')) {
            include(locate_template('/includes/admin/dashboard/maintenance-mode.php'));
            exit();
        }
    }
    public function register_settings()
    {
        // Register any settings you need for your theme options
    }
    public function display_header_admin_notice()
    {
        $screen = get_current_screen();
        if (class_exists("Nioland_Addons")) {
            // Check if the current screen is the header post type edit screen
            if ($screen && $screen->post_type === "header") {
                $this->add_single_tabs("header");
            }
            // Check if the current screen is the footer post type edit screen
            if ($screen && $screen->post_type === "footer") {
                $this->add_single_tabs("footer");
            }
            // Check if the current screen is the mega_menu post type edit screen
            if ($screen && $screen->post_type === "mega_menu") {
                $this->add_single_tabs("megamenu");
            }
            // Check if the current screen is the theme otpion post type edit screen
            if (
                isset($_GET["page"]) &&
                $_GET["page"] === "nioland-theme-options"
            ) {
                $this->add_single_tabs("themeoptions");
            }
        }
 
        if ($screen && $screen->base === "nav-menus") {
            $this->add_single_tabs("menus");
        }

        if ($screen && $screen->base === "widgets") {
            $this->add_single_tabs("widgets"); 
        }
        
        if ( $screen->id === 'appearance_page_install-required-plugins' ) {
            $this->add_single_tabs("plugin");
        }
        if (class_exists("OCDI_Plugin")) {
            // Check if the current screen is the one click post type edit screen
            if (
                isset($_GET["page"]) &&
                $_GET["page"] === "one-click-demo-import"
            ) {
                $this->add_single_tabs("oneclick");
            }
        }
    }

    public function nioland_admin_scripts()  { 
        wp_enqueue_style(
            "nioland-admin-style",
            get_template_directory_uri() .
                "/includes/admin/dashboard/assets/css/theme.css",
            [],
            "1.0.0",
            "all"
        );
        wp_enqueue_script(
            "nioland-admin",
            get_template_directory_uri() .
                "/includes/admin/dashboard/assets/js/admin.js",
            ["jquery"],
            "1.0",
            true
        );
    }
    public function nioland_maintanance_scripts()  {  
        $enable_maintenance_css =   get_nioland_option('enable_maintenance');
        if ( $enable_maintenance_css == true) {
            wp_enqueue_style(
                "nioland-admin-style",
                get_template_directory_uri() .
                    "/includes/admin/dashboard/assets/css/maintanance.css",
                [],
                "1.0.0",
                "all"
            );
        }
    }

    public function display_admin_notice() { 
        $admin_notice_enable =  get_nioland_option('adminnotice'); 
        $admin_dashboard_url = admin_url('admin.php?page=nioland'); 
        ?>
        <div class="admin-notice niored admin-notice-niolands notice notice-info is-dismissible <?php if($admin_notice_enable == false): ?> disable_copt_notice <?php  endif; ?>">
        <ul> 
            <li><?php echo esc_html('1) Check Video Tutorial To Install plugin and Import Demo Content ' , 'nioland'); ?> <a target="_blank" href="<?php echo esc_url('https://www.youtube.com/watch?v=Q5WhkGblMVY');?>"><?php echo esc_html('Click here...' , 'nioland'); ?></a></li>
            <li><?php echo esc_html('2) If you are going to create RTL Site please chcek this video to get start with RTL' , 'nioland'); ?> <a target="_blank" href="<?php echo esc_url('https://www.youtube.com/watch?v=l08P58RtPV0');?>"><?php echo esc_html('Click here...' , 'nioland'); ?></a></li>
        </ul> 
        </div> 
       <div class="admin-notice admin-notice-niolands notice notice-info is-dismissible <?php if($admin_notice_enable == false): ?> disable_copt_notice <?php  endif; ?>">
        <ul> 
            <li><?php echo esc_html('Before Import Demo Content Check the server configuration here' , 'nioland'); ?> <a target="_blank" href="<?php echo esc_url($admin_dashboard_url);?>"><?php echo esc_html('Click here...' , 'nioland'); ?></a></li>
            <li><?php echo esc_html('We are here to help you.For any issues please submit your ticket here' , 'nioland'); ?> <a target="_blank" href="https://steelthemes.ticksy.com/submit/#100019165"><?php echo esc_html('Get Support' , 'nioland'); ?></a></li>
            <li><?php echo esc_html('Looking for nioland Documentation' , 'nioland'); ?> <a target="_blank" href="https://themepanthers.com/documentation/nioland-documentation/"><?php echo esc_html('Click here' , 'nioland'); ?></a></li>
        </ul>
        <p><?php echo esc_html('Disable this notification totally go to nioland -> theme option ->  general settings ->  Disable Admin Notice => Switch Off' , 'nioland'); ?></p>
        </div> 
       <?php
    } 

}

// Create an instance of the admin panel class
new Theme_Admin_Panel();

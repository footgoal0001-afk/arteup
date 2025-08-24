<?php
/*
** ============================== 
**  Get Plugin List 
** ==============================
*/
class Getrequiredpluigns {
	public function __construct() {
		add_action( 'tgmpa_register', array( $this, 'nioland_register_required_plugins' ) );
	}
	public function nioland_register_required_plugins() {

        $plugins = array(
            array(
                'name' => esc_html__('Nioland Addons', 'nioland') ,
                'slug' => 'nioland-addons',
                'source'  => get_template_directory() . '/includes/plugins/nioland-addons.zip',
                'required' => true,
                'force_activation' => false,
                'force_deactivation' => false,
            ) ,
            array(
                'name' => esc_html__('Elementor', 'nioland') ,
                'slug' => 'elementor',
                'required' => true,
                'force_activation' => false,
                'force_deactivation' => false,
            ) ,
            array(
                'name' => esc_html__('Revslider', 'nioland') ,
                'slug' => 'revslider',
                'source'  => get_template_directory() . '/includes/plugins/revslider.zip',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ) ,
            array(
                'name' => esc_html__('Contact Form 7', 'nioland') ,
                'slug' => 'contact-form-7',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ),
            array(
                'name' => esc_html__('WP Job Manager', 'nioland') ,
                'slug' => 'wp-job-manager',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ), 
            array(
                'name' => esc_html__('Woocommerce', 'nioland') ,
                'slug' => 'woocommerce',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ),  
            array(
                'name' => esc_html__('MailChimp for WordPress', 'nioland') ,
                'slug' => 'mailchimp-for-wp',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ), 
            /*
            array(
                'name' => esc_html__('One Click Demo Import', 'nioland') ,
                'slug' => 'one-click-demo-import',
                'required' => false,
                'force_activation' => false,
                'force_deactivation' => false,
            ), 
            array(
                'name' => esc_html__('Nioland Demo Content', 'nioland') ,
                'slug' => 'nioland-demo-import',
                'source'  => get_template_directory() . '/includes/plugins/nioland-demo-import.zip',
                'required' => true,
                'force_activation' => false,
                'force_deactivation' => false,
            ) ,*/
         );

     	$config = array(
			'domain'       => 'nioland', // Text domain - likely want to be the same as your theme.
			'default_path' => '', // Default absolute path to pre-packaged plugins
			'parent_slug'  => 'themes.php',
			'menu'         => 'install-required-plugins', // Menu slug
			'has_notices'  => true, // Show admin notices or not
			'is_automatic' => false, // Automatically activate plugins after installation or not
			'message'      => '', // Message to output right before the plugins table
			'strings'      => array(
				'page_title'                      => esc_html__( 'Install Required Plugins', 'nioland' ),
				'menu_title'                      => esc_html__( 'Install Plugins', 'nioland' ),
				'installing'                      => esc_html__( 'Installing Plugin: %s', 'nioland' ), // %1$s = plugin name
				'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'nioland' ),
				'notice_can_install_required'     => _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'nioland' ), // %1$s = plugin name(s)
				'notice_can_install_recommended'  => _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'nioland' ), // %1$s = plugin name(s)
				'notice_cannot_install'           => _n_noop( 'Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'nioland' ), // %1$s = plugin name(s)
				'notice_can_activate_required'    => _n_noop( 'The following required plugin is currently inactive: %1$s.', 'The following required plugins are currently inactive: %1$s.', 'nioland' ), // %1$s = plugin name(s)
				'notice_can_activate_recommended' => _n_noop( 'The following recommended plugin is currently inactive: %1$s.', 'The following recommended plugins are currently inactive: %1$s.', 'nioland' ), // %1$s = plugin name(s)
				'notice_cannot_activate'          => _n_noop( 'Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'nioland' ), // %1$s = plugin name(s)
				'notice_ask_to_update'            => _n_noop( 'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'nioland' ), // %1$s = plugin name(s)
				'notice_cannot_update'            => _n_noop( 'Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'nioland' ), // %1$s = plugin name(s)
				'install_link'                    => _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'nioland' ),
				'activate_link'                   => _n_noop( 'Activate installed plugin', 'Activate installed plugins', 'nioland' ),
				'return'                          => esc_html__( 'Return to Required Plugins Installer', 'nioland' ),
				'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'nioland' ),
				'complete'                        => esc_html__( 'All plugins installed and activated successfully. %s', 'nioland' ), // %1$s = dashboard link
				'nag_type'                        => 'updated', // Determines admin notice type - can only be 'updated' or 'error'
			),
		);

		tgmpa( $plugins, $config );
	}
}
new Getrequiredpluigns();


 

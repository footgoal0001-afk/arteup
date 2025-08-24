<?php

class ACS_Settings_Page {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_settings_page() {
        add_options_page(
            'Auto Content Scraper Settings',
            'Auto Content Scraper',
            'manage_options',
            'acs-settings',
            array( $this, 'render_settings_page' )
        );
    }

    public function register_settings() {
        register_setting( 'acs_settings_group', 'acs_google_api_key' );

        add_settings_section(
            'acs_api_settings_section',
            'API Settings',
            null,
            'acs-settings'
        );

        add_settings_field(
            'acs_google_api_key',
            'Google Places API Key',
            array( $this, 'render_api_key_field' ),
            'acs-settings',
            'acs_api_settings_section'
        );
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>Auto Content Scraper Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'acs_settings_group' );
                do_settings_sections( 'acs-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function render_api_key_field() {
        $api_key = get_option( 'acs_google_api_key' );
        echo '<input type="text" name="acs_google_api_key" value="' . esc_attr( $api_key ) . '" size="50" />';
    }
}

new ACS_Settings_Page();

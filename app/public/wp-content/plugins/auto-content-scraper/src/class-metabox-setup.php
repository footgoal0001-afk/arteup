<?php

class ACS_Metabox_Setup {

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_campaign_metabox' ) );
        add_action( 'save_post', array( $this, 'save_campaign_metabox' ) );
    }

    public function add_campaign_metabox() {
        add_meta_box(
            'acs_campaign_settings',
            __( 'Campaign Settings', 'auto-content-scraper' ),
            array( $this, 'render_campaign_metabox' ),
            'campaign',
            'normal',
            'high'
        );
    }

    public function render_campaign_metabox( $post ) {
        wp_nonce_field( 'acs_campaign_settings_nonce', 'acs_campaign_settings_nonce' );

        $fields = [
            '_city' => 'City',
            '_keyword' => 'Keyword',
        ];

        foreach ($fields as $key => $label) {
            $value = get_post_meta( $post->ID, $key, true );
            $id = 'acs' . $key;
            echo '<div style="margin-top: 10px;">';
            echo '<label for="' . esc_attr($id) . '" style="display:inline-block; width: 150px;">' . esc_html__( $label, 'auto-content-scraper' ) . '</label> ';
            echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" value="' . esc_attr( $value ) . '" size="50" />';
            echo '</div>';
        }
    }

    public function save_campaign_metabox( $post_id ) {
        if ( ! isset( $_POST['acs_campaign_settings_nonce'] ) || ! wp_verify_nonce( $_POST['acs_campaign_settings_nonce'], 'acs_campaign_settings_nonce' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! isset( $_POST['post_type'] ) || 'campaign' != $_POST['post_type'] || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $fields = [
            '_city',
            '_keyword',
        ];

        foreach ($fields as $key) {
            $post_key = 'acs' . $key;
            if ( isset( $_POST[$post_key] ) ) {
                $sanitized_value = sanitize_text_field( $_POST[$post_key] );
                update_post_meta( $post_id, $key, $sanitized_value );
            }
        }
    }
}

new ACS_Metabox_Setup();

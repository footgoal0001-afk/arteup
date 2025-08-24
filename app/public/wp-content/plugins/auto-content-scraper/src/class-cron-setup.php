<?php

class ACS_Cron_Setup {

    public function __construct() {
        add_action( 'init', array( $this, 'schedule_campaign_processing' ) );
        add_action( 'acs_process_campaigns_event', array( $this, 'process_all_campaigns' ) );
        register_deactivation_hook( ACS_PLUGIN_FILE, array( $this, 'unschedule_campaign_processing' ) );
    }

    public function schedule_campaign_processing() {
        if ( ! wp_next_scheduled( 'acs_process_campaigns_event' ) ) {
            wp_schedule_event( time(), 'daily', 'acs_process_campaigns_event' ); // Schedule daily
        }
    }

    public function unschedule_campaign_processing() {
        $timestamp = wp_next_scheduled( 'acs_process_campaigns_event' );
        wp_unschedule_event( $timestamp, 'acs_process_campaigns_event' );
    }

    public function process_all_campaigns() {
        $campaigns = get_posts( array(
            'post_type'      => 'campaign',
            'posts_per_page' => -1,
            'fields'         => 'ids', // Only get post IDs
        ) );

        if ( ! empty( $campaigns ) ) {
            $processor = new ACS_Processor();
            foreach ( $campaigns as $campaign_id ) {
                $processor->run_campaign( $campaign_id );
            }
        }
    }
}

new ACS_Cron_Setup();

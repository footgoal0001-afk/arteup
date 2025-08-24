<?php

class ACS_Processor {

    private $api_key;

    public function __construct() {
        $this->api_key = get_option( 'acs_google_api_key' );
    }

    public function run_campaign( $campaign_id ) {
        if ( empty( $this->api_key ) ) {
            error_log( 'Auto Content Scraper: Google Places API Key is not set.' );
            return new WP_Error( 'api_key_missing', 'Google Places API Key is not set.' );
        }

        $city = get_post_meta( $campaign_id, '_city', true );
        $keyword = get_post_meta( $campaign_id, '_keyword', true );

        if ( empty( $city ) || empty( $keyword ) ) {
            error_log( 'Auto Content Scraper: City or Keyword is missing for campaign ID ' . $campaign_id );
            return new WP_Error( 'missing_data', 'City or Keyword is missing for campaign.' );
        }

        $places = $this->fetch_places_from_google( $city, $keyword );

        if ( is_wp_error( $places ) ) {
            return $places;
        }

        foreach ( $places as $place ) {
            $this->create_or_update_post( $place, $campaign_id );
        }

        return true;
    }

    private function fetch_places_from_google( $city, $keyword ) {
        $url = add_query_arg( array(
            'query' => urlencode( $keyword . ' in ' . $city ),
            'key'   => $this->api_key,
        ), 'https://maps.googleapis.com/maps/api/place/textsearch/json' );

        $response = wp_remote_get( $url );

        if ( is_wp_error( $response ) ) {
            error_log( 'Auto Content Scraper: Google Places API request failed: ' . $response->get_error_message() );
            return $response;
        }

        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body );

        if ( json_last_error() !== JSON_ERROR_NONE ) {
            error_log( 'Auto Content Scraper: Failed to decode Google Places API response: ' . json_last_error_msg() );
            return new WP_Error( 'json_decode_error', 'Failed to decode Google Places API response.' );
        }

        if ( ! isset( $data->results ) || ! is_array( $data->results ) ) {
            error_log( 'Auto Content Scraper: Invalid Google Places API response structure.' );
            return new WP_Error( 'invalid_response', 'Invalid Google Places API response structure.' );
        }

        return $data->results;
    }

    private function create_or_update_post( $place_data, $campaign_id ) {
        // Check if a post for this place already exists to avoid duplicates
        // For simplicity, we'll use place_id as a unique identifier.
        // In a real scenario, you might want to search by title or other unique meta.
        $existing_posts = get_posts( array(
            'post_type'  => 'listing', // Assuming 'listing' is the target post type from XML
            'meta_key'   => '_google_place_id', // Custom meta key to store Google Place ID
            'meta_value' => $place_data->place_id,
            'fields'     => 'ids',
            'posts_per_page' => 1,
        ) );

        $post_id = 0;
        if ( ! empty( $existing_posts ) ) {
            $post_id = $existing_posts[0];
            error_log( 'Auto Content Scraper: Updating existing post for place ID ' . $place_data->place_id . ' (Post ID: ' . $post_id . ')' );
        } else {
            error_log( 'Auto Content Scraper: Creating new post for place ID ' . $place_data->place_id );
        }

        $new_post = array(
            'post_title'   => sanitize_text_field( $place_data->name ),
            'post_content' => isset( $place_data->formatted_address ) ? sanitize_textarea_field( $place_data->formatted_address ) : '', // Using address as content for now
            'post_status'  => 'publish',
            'post_type'    => 'listing', // Target post type
            'meta_input'   => array(
                '_google_place_id' => $place_data->place_id,
                '_address'         => isset( $place_data->formatted_address ) ? sanitize_text_field( $place_data->formatted_address ) : '',
                '_geolocation_lat' => isset( $place_data->geometry->location->lat ) ? $place_data->geometry->location->lat : '',
                '_geolocation_long' => isset( $place_data->geometry->location->lng ) ? $place_data->geometry->location->lng : '',
                // Add more fields as needed from place_data
            ),
        );

        if ( $post_id ) {
            $new_post['ID'] = $post_id;
            $post_id = wp_update_post( $new_post );
        } else {
            $post_id = wp_insert_post( $new_post );
        }

        if ( is_wp_error( $post_id ) ) {
            error_log( 'Auto Content Scraper: Failed to create/update post: ' . $post_id->get_error_message() );
            return $post_id;
        }

        // Handle phone number (if available)
        if ( isset( $place_data->formatted_phone_number ) ) {
            update_post_meta( $post_id, '_phone', sanitize_text_field( $place_data->formatted_phone_number ) );
        }

        // Handle website (if available)
        if ( isset( $place_data->website ) ) {
            update_post_meta( $post_id, '_website', esc_url_raw( $place_data->website ) );
        }

        // Handle photos (featured image and gallery)
        if ( isset( $place_data->photos ) && is_array( $place_data->photos ) && ! empty( $place_data->photos ) ) {
            $this->handle_place_photos( $post_id, $place_data->photos, $place_data->name );
        }

        return $post_id;
    }

    private function handle_place_photos( $post_id, $photos, $place_name ) {
        if ( ! function_exists( 'media_handle_sideload' ) ) {
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
            require_once( ABSPATH . 'wp-admin/includes/media.php' );
        }

        $gallery_ids = array();

        // Use the first photo as featured image
        $first_photo = $photos[0];
        $photo_url = add_query_arg( array(
            'maxwidth' => 800, // Max width for the image
            'photoreference' => $first_photo->photo_reference,
            'key' => $this->api_key,
        ), 'https://maps.googleapis.com/maps/api/place/photo' );

        $featured_image_id = $this->sideload_image_to_media_library( $photo_url, $post_id, $place_name . ' Featured Image' );

        if ( ! is_wp_error( $featured_image_id ) ) {
            set_post_thumbnail( $post_id, $featured_image_id );
            $gallery_ids[] = $featured_image_id; // Add featured image to gallery
        } else {
            error_log( 'Auto Content Scraper: Failed to set featured image for post ' . $post_id . ': ' . $featured_image_id->get_error_message() );
        }

        // Add remaining photos to gallery
        for ( $i = 1; $i < count( $photos ); $i++ ) {
            $photo = $photos[$i];
            $photo_url = add_query_arg( array(
                'maxwidth' => 800,
                'photoreference' => $photo->photo_reference,
                'key' => $this->api_key,
            ), 'https://maps.googleapis.com/maps/api/place/photo' );

            $attachment_id = $this->sideload_image_to_media_library( $photo_url, $post_id, $place_name . ' Gallery Image ' . $i );

            if ( ! is_wp_error( $attachment_id ) ) {
                $gallery_ids[] = $attachment_id;
            } else {
                error_log( 'Auto Content Scraper: Failed to add gallery image for post ' . $post_id . ': ' . $attachment_id->get_error_message() );
            }
        }

        if ( ! empty( $gallery_ids ) ) {
            update_post_meta( $post_id, '_gallery', $gallery_ids ); // Save gallery as an array of IDs
        }
    }

    private function sideload_image_to_media_library( $image_url, $post_id, $desc = null ) {
        $tmp = download_url( $image_url );
        if ( is_wp_error( $tmp ) ) {
            return $tmp;
        }

        $file_array = array();
        $file_array['name'] = basename( $image_url );
        $file_array['tmp_name'] = $tmp;

        // If you want to validate the file type, you can do it here.
        // For now, we'll let media_handle_sideload handle it.

        $id = media_handle_sideload( $file_array, $post_id, $desc );

        // If error storing permanently, unlink
        if ( is_wp_error( $id ) ) {
            @unlink( $file_array['tmp_name'] );
        }

        return $id;
    }
}

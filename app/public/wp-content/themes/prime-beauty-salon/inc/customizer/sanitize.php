
<?php
/**
 * Sanitization functions.
 *
 * @package Prime Beauty Salon
 */

if ( ! function_exists( 'prime_beauty_salon_sanitize_select' ) ) :

	/**
	 * Sanitize select.
	 *
	 * @since 1.0.0
	 *	
	 */
	function prime_beauty_salon_sanitize_select( $input, $setting ) {

		// Ensure input is a slug.
		$input = sanitize_key( $input );

		// Get list of choices from the control associated with the setting.
		$choices = $setting->manager->get_control( $setting->id )->choices;

		// If the input is a valid key, return it; otherwise, return the default.
		return ( array_key_exists( $input, $choices ) ? $input : $setting->default );

	}

endif;

if ( ! function_exists( 'prime_beauty_salon_dropdown_pages' ) ) :
	function prime_beauty_salon_dropdown_pages( $page_id, $setting ) {
	  // Ensure $input is an absolute integer.
	  $page_id = absint( $page_id );
	  
	  // If $page_id is an ID of a published page, return it; otherwise, return the default.
	  return ( 'publish' == get_post_status( $page_id ) ? $page_id : $setting->default );
	}
endif;

if ( ! function_exists( 'prime_beauty_salon_dropdown_posts' ) ) :

	/**
	 * Post Dropdown.
	 *
	 * @since 1.0.0	 *
	 */
	function prime_beauty_salon_dropdown_posts() {

		$posts = get_posts( array( 'numberposts' => -1 ) );
		$choices = array();
		$choices[0] = esc_html__( '--Select--', 'prime-beauty-salon' );
		foreach ( $posts as $post ) {
			$choices[$post->ID] = $post->post_title;
		}
		return $choices;
	}

endif;

if ( ! function_exists( 'prime_beauty_salon_sanitize_checkbox' ) ) :

	/**
	 * Sanitize checkbox.
	 *
	 * @since 1.0.0
	 *	
	 */
	function prime_beauty_salon_sanitize_checkbox( $checked ) {

		return ( ( isset( $checked ) && true === $checked ) ? true : false );

	}

endif;


if ( ! function_exists( 'prime_beauty_salon_sanitize_number_range' ) ) :

	/**
	 * Sanitize number range.
	 *	
	 */
	function prime_beauty_salon_sanitize_number_range( $input, $setting ) {

		// Ensure input is an absolute integer.
		$input = absint( $input );

		// Get the input attributes associated with the setting.
		$atts = $setting->manager->get_control( $setting->id )->input_attrs;

		// Get min.
		$min = ( isset( $atts['min'] ) ? $atts['min'] : $input );

		// Get max.
		$max = ( isset( $atts['max'] ) ? $atts['max'] : $input );

		// Get Step.
		$step = ( isset( $atts['step'] ) ? $atts['step'] : 1 );

		// If the input is within the valid range, return it; otherwise, return the default.
		return ( $min <= $input && $input <= $max && is_int( $input / $step ) ? $input : $setting->default );

	}

endif;

if ( ! function_exists( 'prime_beauty_salon_sanitize_textarea_content' ) ) :

	/**
	 * Sanitize textarea content.
	 *
	 * @since 1.0.0
	 *
	 */
	function prime_beauty_salon_sanitize_textarea_content( $input, $setting ) {

		return ( stripslashes( wp_filter_post_kses( addslashes( $input ) ) ) );

	}
endif;

if ( ! function_exists( 'prime_beauty_salon_sanitize_phone_number' ) ) :

	/**
	 * Sanitize Phone number.
	 *
	 * @since 1.0.0
	 *	
	 */
	function prime_beauty_salon_sanitize_phone_number( $phone ) {
		return preg_replace( '/[^\d+]/', '', $phone );
	}

endif;


/**
 * Sanitize the text alignment options.
 *
 * @param string $input The input to be sanitized.
 * @return string The sanitized input.
 */
function prime_beauty_salon_sanitize_text_alignment($input) {
    $valid = array('left', 'center', 'right');
    
    if (in_array($input, $valid, true)) {
        return $input;
    }

    return 'left';
}
// Sanitize Font Weight
function prime_beauty_salon_sanitize_font_weight( $value ) {
    $valid = array( '100', '200', '300', '400', '500', '600', '700', '800', '900' );
    return in_array( $value, $valid ) ? $value : '400';
}

// Sanitize Text Transform
function prime_beauty_salon_sanitize_text_transform( $value ) {
    $valid = array( 'none', 'capitalize', 'uppercase', 'lowercase' );
    return in_array( $value, $valid ) ? $value : 'none';
}

function prime_beauty_salon_sanitize_choices( $input, $setting ) {
    global $wp_customize; 
    $control = $wp_customize->get_control( $setting->id ); 
    if ( array_key_exists( $input, $control->choices ) ) {
        return $input;
    } else {
        return $setting->default;
    }
}


function prime_beauty_salon_sanitize_theme_width($input) {
    // Define the valid options
    $valid = array('full-width', 'container-fluid', 'container');
    
    // Check if the input is in the array of valid options, otherwise return the default.
    if (in_array($input, $valid, true)) {
        return $input;
    }
    
    // Default fallback if the input is not valid.
    return 'full-width';
}

// range contol
function prime_beauty_salon_sanitize_number_absint( $prime_beauty_salon_number, $prime_beauty_salon_setting ) {

	// Ensure input is an absolute integer.
	$prime_beauty_salon_number = absint( $prime_beauty_salon_number );

	// Get the input attributes associated with the prime_beauty_salon_setting.
	$prime_beauty_salon_atts = $prime_beauty_salon_setting->manager->get_control( $prime_beauty_salon_setting->id )->input_attrs;

	// Get minimum number in the range.
	$prime_beauty_salon_min = ( isset( $prime_beauty_salon_atts['min'] ) ? $prime_beauty_salon_atts['min'] : $prime_beauty_salon_number );

	// Get maximum number in the range.
	$prime_beauty_salon_max = ( isset( $prime_beauty_salon_atts['max'] ) ? $prime_beauty_salon_atts['max'] : $prime_beauty_salon_number );

	// Get step.
	$prime_beauty_salon_step = ( isset( $prime_beauty_salon_atts['step'] ) ? $prime_beauty_salon_atts['step'] : 1 );

	// If the number is within the valid range, return it; otherwise, return the default
	return ( $prime_beauty_salon_min <= $prime_beauty_salon_number && $prime_beauty_salon_number <= $prime_beauty_salon_max && is_int( $prime_beauty_salon_number / $prime_beauty_salon_max ) ? $prime_beauty_salon_number : $prime_beauty_salon_setting->default );
}


/*------------------------------------------------------------------------*/

function prime_beauty_salon_sanitize_scroll_top_alignment($input) {
    $valid = array('right-align', 'center-align', 'left-align');

    if (in_array($input, $valid, true)) {
        return $input;
    }

    return 'right-align'; 
}

/*------------------------------------------------------------------------*/

function prime_beauty_salon_sanitize_pagination_alignment($input) {
    $valid = array('right-align', 'center-align', 'left-align');

    if (in_array($input, $valid, true)) {
        return $input;
    }

    return 'left-align'; 
}

/*------------------------------------------------------------------------*/

// Sanitize Sortable control.
function prime_beauty_salon_sanitize_sortable( $val, $setting ) {
    if ( is_string( $val ) || is_numeric( $val ) ) {
        return array(
            esc_attr( $val ),
        );
    }
    $sanitized_value = array();
    foreach ( $val as $item ) {
        if ( isset( $setting->manager->get_control( $setting->id )->choices[ $item ] ) ) {
            $sanitized_value[] = esc_attr( $item );
        }
    }
    return $sanitized_value;
}
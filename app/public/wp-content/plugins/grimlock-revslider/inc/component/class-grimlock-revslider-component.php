<?php
/**
 * Grimlock_RevSlider_Component Class
 *
 * @author  Themosaurus
 * @since   1.0.0
 * @package grimlock
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The component to display the Slider Revolution shortcode.
 */
class Grimlock_RevSlider_Component extends Grimlock_Section_Component {
	/**
	 * Display the current component with props data on page.
	 *
	 * @since 1.0.0
	 */
	public function render() {
		if ( $this->is_displayed() ) :
			echo do_shortcode( $this->props['shortcode'] );
		endif;
	}
}
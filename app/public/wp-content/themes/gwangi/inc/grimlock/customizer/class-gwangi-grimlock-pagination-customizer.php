<?php
/**
 * Gwangi_Grimlock_Pagination_Customizer Class
 *
 * @author   Themosaurus
 * @since    1.0.0
 * @package grimlock
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The pagination class for the Customizer.
 */
class Gwangi_Grimlock_Pagination_Customizer {
	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_filter( 'grimlock_pagination_customizer_defaults',       array( $this, 'change_defaults'    ), 10, 1 );
	}

	/**
	 * Change default values and control settings for the Customizer.
	 *
	 * @since 1.0.0
	 *
	 * @param  array $defaults The array of default values for the Customizer controls.
	 *
	 * @return array           The updated array of default values for the Customizer controls.
	 */
	public function change_defaults( $defaults ) {
		$defaults['pagination_background_color']       = GWANGI_PAGINATION_BACKGROUND_COLOR;
		$defaults['pagination_hover_background_color'] = GWANGI_PAGINATION_HOVER_BACKGROUND_COLOR;
		$defaults['pagination_color']                  = GWANGI_PAGINATION_COLOR;
		$defaults['pagination_hover_color']            = GWANGI_PAGINATION_HOVER_COLOR;
		$defaults['pagination_border_width']           = GWANGI_BORDER_WIDTH;
		$defaults['pagination_border_color']           = GWANGI_PAGINATION_BORDER_COLOR;
		$defaults['pagination_hover_border_color']     = GWANGI_PAGINATION_HOVER_BORDER_COLOR;
		$defaults['pagination_padding_y']              = .8; // px.
		$defaults['pagination_padding_x']              = 1.5; // px.
		$defaults['pagination_border_radius']          = GWANGI_BORDER_RADIUS;
		return $defaults;
	}

}

return new Gwangi_Grimlock_Pagination_Customizer();

<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Class Grimlock_RevSlider
 *
 * @author  octopix
 * @since   1.0.0
 * @package grimlock-revslider/inc
 */
class Grimlock_RevSlider {
	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		load_plugin_textdomain( 'grimlock-revslider', false, 'grimlock-revslider/languages' );

		require_once GRIMLOCK_REVSLIDER_PLUGIN_DIR_PATH . 'inc/component/class-grimlock-revslider-component.php';
		require_once GRIMLOCK_REVSLIDER_PLUGIN_DIR_PATH . 'inc/customizer/class-grimlock-revslider-customizer.php';

		add_action( 'template_redirect', array( $this, 'change_custom_header' ), 10, 1 );
	}

	/**
	 * Change the Header by the RevSlider for the front page.
	 *
	 * @since 1.0.0
	 */
	public function change_custom_header() {
		if ( is_front_page() ) {
			global $grimlock;
			remove_action( 'grimlock_custom_header', array( $grimlock, 'custom_header' ), 10    );
			add_action(    'grimlock_custom_header', array( $this,     'custom_header' ), 10, 1 );
		}
	}

	/**
	 * Display the RevSlider section in front page instead of the Custom Header.
	 *
	 * @param array $args
	 * @since 1.0.0
	 */
	public function custom_header( $args ) {
		$args = apply_filters( 'grimlock_revslider_args', wp_parse_args( $args, array(
			'id' => 'revslider',
		) ) );
		$revslider = new Grimlock_RevSlider_Component( $args );
		$revslider->render();
	}
}
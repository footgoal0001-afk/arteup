<?php
/**
 * Grimlock_RevSlider_Customizer Class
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
 * The Grimlock Customizer class for the RevSlider section.
 */
class Grimlock_RevSlider_Customizer extends Grimlock_Base_Customizer {
	/**
	 * @var string $title The priority for the section in the Customizer.
	 * @since 1.0.0
	 */
	protected $priority;

	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->section = 'grimlock_revslider_customizer_section';
		$this->title   = esc_html__( 'Slider Revolution', 'grimlock-revslider' );

		add_action( 'after_setup_theme',       array( $this, 'add_customizer_fields' ), 20    );
		add_filter( 'grimlock_revslider_args', array( $this, 'add_args'              ), 10, 1 );
		add_filter( 'body_class',              array( $this, 'add_body_classes'      ), 10, 1 );
	}

	/**
	 * Add custom classes to section region in page.
	 *
	 * @since 1.0.0
	 *
	 * @param array $classes The array of classes.
	 *
	 * @return array The array of classes
	 */
	public function add_body_classes( $classes ) {
		if ( is_front_page() ) {
			$classes[] = 'grimlock--revslider-displayed';

			$keys = array(
				array_search( 'grimlock--custom_header-displayed',          $classes, true ),
				array_search( 'grimlock--custom_header-title-displayed',    $classes, true ),
				array_search( 'grimlock--custom_header-subtitle-displayed', $classes, true ),
			);

			foreach( $keys as $key ) {
				if ( false !== $key ) {
					unset( $classes[ $key ] );
				}
			}
		}
		return $classes;
	}

	/**
	 * Add arguments using theme mods to customize the region component.
	 *
	 * @param array $args The default arguments to render the region.
	 *
	 * @return array      The arguments to render the region.
	 */
	public function add_args( $args ) {
		$args['displayed'] = '' !== $this->get_theme_mod( 'revslider_shortcode' );
		$args['shortcode'] = $this->get_theme_mod( 'revslider_shortcode' );
		return $args;
	}

	/**
	 * Register default values, settings and custom controls for the Theme Customizer.
	 *
	 * @since 1.0.0
	 */
	public function add_customizer_fields() {
		$this->defaults = apply_filters( 'grimlock_revslider_customizer_defaults', array(
			'revslider_shortcode' => '',
		) );

		$this->add_section(         array( 'priority' => 1000 ) );
		$this->add_shortcode_field( array( 'priority' => 10   ) );
	}

	/**
	 * Add a Kirki section in the Customizer.
	 *
	 * @param array $args
	 * @since 1.0.0
	 */
	protected function add_section( $args = array() ) {
		if ( class_exists( 'Kirki' ) ) {
			$args = wp_parse_args( $args, array(
				'title'    => $this->title,
				'priority' => isset( $args['priority'] ) ? $args['priority'] : 20,
			) );

			Kirki::add_section( $this->section, apply_filters( "{$this->section}_args", $args ) );
		}
	}

	/**
	 * Add a Kirki text field to set the shortcode in the Customizer.
	 *
	 * @param array $args
	 * @since 1.0.0
	 */
	protected function add_shortcode_field( $args = array() ) {
		if ( class_exists( 'Kirki' ) ) {
			$args = wp_parse_args( $args, array(
				'type'              => 'text',
				'label'             => esc_attr__( 'Shortcode', 'grimlock-revslider' ),
				'section'           => $this->section,
				'settings'          => 'revslider_shortcode',
				'default'           => $this->get_default( 'revslider_shortcode' ),
				'priority'          => 10,
				'sanitize_callback' => array( $this, 'sanitize_shortcode_field' ),
			) );

			Kirki::add_field( 'grimlock', apply_filters( 'grimlock_revslider_customizer_shortcode_field_args', $args ) );
		}
	}

	/**
	 * Sanitize the shortcode string.
	 *
	 * @param string $value
	 * @since 1.0.0
	 *
	 * @return string The sanitized shortcode string.
	 */
	public function sanitize_shortcode_field( $value ) {
		$pattern = get_shortcode_regex();
		if ( preg_match_all( '/'. $pattern .'/s', $value, $matches ) ) {
			return $value;
		}
		return '';
	}
}

return new Grimlock_RevSlider_Customizer();

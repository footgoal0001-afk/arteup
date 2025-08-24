<?php
/**
 * Class Grimlock_GamiPress
 *
 * @author  Themosaurus
 * @since   1.0.0
 * @package grimlock-gamipress
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The main Grimlock for GamiPress class.
 */
class Grimlock_GamiPress {
	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		load_plugin_textdomain( 'grimlock-gamipress', false, 'grimlock-gamipress/languages' );

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts'  ), 10 );
		add_filter( 'body_class',         array( $this, 'add_body_classes' ), 10 );

		remove_filter( 'bp_get_member_avatar',      'gamipress_bp_get_member_avatar'                     );
		add_action(    'bp_directory_members_item', array( $this, 'add_members_item_gamipress_details' ) );
	}

	/**
	 * Enqueue scripts
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_style( 'grimlock-gamipress', GRIMLOCK_GAMIPRESS_PLUGIN_DIR_URL . 'assets/css/style.css', array(), GRIMLOCK_GAMIPRESS_VERSION );

		/*
		 * Load style-rtl.css instead of style.css for RTL compatibility
		 */
		wp_style_add_data( 'grimlock-gamipress', 'rtl', 'replace' );

		wp_enqueue_script( 'grimlock-gamipress', GRIMLOCK_GAMIPRESS_PLUGIN_DIR_URL . 'assets/js/main.js', array( 'jquery' ), GRIMLOCK_GAMIPRESS_VERSION, true );
	}

	/**
	 * Add custom classes to body to modify layout.
	 *
	 * @param array $classes The array of body classes
	 *
	 * @return array The array of body classes
	 */
	public function add_body_classes( $classes ) {
		$index = array_search( 'badge', $classes );
		if ( false !== $index ) {
			$classes[ $index ] = 'gamipress-badge';
		}

		if ( function_exists( 'gamipress_is_single_achievement' ) && gamipress_is_single_achievement() ) {
			$classes[] = 'single-gamipress-achievement';
		}

		if ( function_exists( 'gamipress_is_single_rank' ) && gamipress_is_single_rank() ) {
			$classes[] = 'single-gamipress-rank';
		}

		return $classes;
	}

	/**
	 * Display the gamipress details in members items
	 */
	public function add_members_item_gamipress_details() {

		global $members_template;

		if ( empty( $members_template->member->id ) ) {
			return;
		}

		$user_id = $members_template->member->id;

		if ( function_exists( 'gamipress_bp_user_details_display' ) ) {
			gamipress_bp_user_details_display( $user_id, 'listing' );
		}
	}
}

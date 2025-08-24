<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Prime Beauty Salon
 */

if ( ! function_exists( 'prime_beauty_salon_posted_on' ) ) :
/**
 * Prints HTML with meta information for the current post-date/time and author.
 */
function prime_beauty_salon_posted_on() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
	

	$time_string = sprintf( $time_string,
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);

	$posted_on = sprintf(
		'%s',
		'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
	);

	if( is_single() ){
		$prime_beauty_salon_author_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_author_setting' );
		if ( $prime_beauty_salon_author_setting ){
			$prime_beauty_salon_byline = sprintf(
		        esc_html_x( 'By %s', 'post author', 'prime-beauty-salon' ),
		        '<span class="author vcard"><a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '" class="url" itemprop="url">' . esc_html( get_the_author_meta( 'display_name' ) ) . '</a></span>'
		    );
		    echo '<span class="byline">' . $prime_beauty_salon_byline . '</span>';
		}
	}
	$prime_beauty_salon_date_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_date_setting' );
		if ( $prime_beauty_salon_date_setting ){
		echo '<span class="date">' . $posted_on . '</span>'; // WPCS: XSS OK.
	}

}
endif;

if ( ! function_exists( 'prime_beauty_salon_entry_meta' ) ) :
/**
 * Prints HTML with meta information for the categories, tags and comments.
 */
function prime_beauty_salon_entry_meta() {

	$prime_beauty_salon_cat_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_categories_setting' );
		if ( $prime_beauty_salon_cat_setting ){
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'prime-beauty-salon' ) );
			if ( $categories_list && prime_beauty_salon_categorized_blog() ) {
				printf( '<span class="cat-links">%1$s</span>', $categories_list ); // WPCS: XSS OK.
			}
		}
	}

	if ( is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		$prime_beauty_salon_comment_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_comment_setting' );
		if ( $prime_beauty_salon_comment_setting ){
			echo '<span class="comments-link">';
			/* translators: %s: post title */
			comments_popup_link( sprintf( wp_kses( __( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'prime-beauty-salon' ), array( 'span' => array( 'class' => array() ) ) ), get_the_title() ) );
			echo '</span>';
		}
	}
}
endif;

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function prime_beauty_salon_categorized_blog() {
	if ( false === ( $prime_beauty_salon_all_the_cool_cats = get_transient( 'prime_beauty_salon_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$prime_beauty_salon_all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$prime_beauty_salon_all_the_cool_cats = count( $prime_beauty_salon_all_the_cool_cats );

		set_transient( 'prime_beauty_salon_categories', $prime_beauty_salon_all_the_cool_cats );
	}

	if ( $prime_beauty_salon_all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so prime_beauty_salon_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so prime_beauty_salon_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in prime_beauty_salon_categorized_blog.
 */
function prime_beauty_salon_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'prime_beauty_salon_categories' );
}
add_action( 'edit_category', 'prime_beauty_salon_category_transient_flusher' );
add_action( 'save_post',     'prime_beauty_salon_category_transient_flusher' );
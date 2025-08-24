<?php
/**
 * Template for displaying search forms
 *
 * @package Prime Beauty Salon
 */

?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <span class="screen-reader-text"><?php echo esc_html_x( 'Search for:', 'label', 'prime-beauty-salon' ) ?></span>
        <input type="search" class="search-field" placeholder="<?php echo esc_attr( 'Search ...', 'placeholder', 'prime-beauty-salon' ) ?>" value="<?php the_search_query() ?>" name="s" title="<?php echo esc_attr( 'Search for:', 'label', 'prime-beauty-salon' ) ?>" />
    </label>
    <button type="submit" class="search-submit" value="<?php echo esc_attr( 'Search', 'submit button', 'prime-beauty-salon' ) ?>"><i class="fas fa-search"></i></button>
</form>
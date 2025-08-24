<?php

/**
 * The sidebar containing the main widget area
 *
 * @package WordPress
 * @subpackage ri-charitable
 * @since ri-charitable 1.0
 */

$sidebar_left = get_theme_mod('rit_default_left_sidebar', 'sidebar-1');

?>

<?php if ( is_active_sidebar( $sidebar_left ) ) : ?>
    <div id="widget-area" class="widget-area" role="complementary">
        <?php dynamic_sidebar( $sidebar_left ); ?>
    </div><!-- .widget-area -->
<?php endif; ?>

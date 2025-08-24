<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the "site-content" div and all content after.
 *
 * @package WordPress
 * @subpackage ri-charitable
 * @since ri-charitable 1.0
 */
?>

</div><!-- .site-content -->
</div><!-- .site-container -->
</div><!-- .site -->
<?php if(get_theme_mod('rit_page_layout', '1') == 0) { ?>
</div>
<?php } ?>
<?php
$rit_disible_mr_footer = $rit_logofooter_image = '';
$rit_footer_style = get_theme_mod('rit_footer_style', 'style-1');
if (!is_404()) {
    $rit_disible_mr_footer = get_post_meta(get_the_ID(), 'rit_disible_mr_footer', true);
    $rit_logofooter_image = get_post_meta(get_the_ID(), 'rit_logofooter_image', true);
    if(get_post_meta(get_the_ID(), 'rit_footer_style', true) != 'default'){
        $rit_footer_style = get_post_meta(get_the_ID(), 'rit_footer_style', true);
    }
}
if ($rit_logofooter_image) {
    $footer_logo = wp_get_attachment_url($rit_logofooter_image, 'full');
}
$class_footer = $rit_footer_style;
if ($rit_disible_mr_footer) {
    $class_footer .= ' no-margin-content';
}
?>
<footer id="colophon" class="site-footer <?php echo esc_attr($class_footer); ?>">
    <?php
    if (get_theme_mod('rit_default_footer', '1') != 'none') {
        get_template_part('included/templates/footer/footer', '1');
    }
    ?>
</footer>

<?php wp_footer(); ?>

</body>
</html>



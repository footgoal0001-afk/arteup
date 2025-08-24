<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "site-content" div.
 *
 * @package WordPress
 * @subpackage ri-charitable
 * @since ri-charitable 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php if (get_theme_mod('rit_enable_responsive', '1')) { ?>
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php } ?>
    <link rel="profile" href="http://gmpg.org/xfn/11"/>
    <?php if(function_exists( 'wp_site_icon' )) {
        wp_site_icon();
    } else { ?>
        <?php if (get_theme_mod('dgt_favicon')) : ?>
            <link rel="shortcut icon" href="<?php echo esc_url(get_theme_mod('dgt_favicon')); ?>"/>
        <?php endif; ?>
    <?php } ?>
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <!--[if lt IE 9]>
    <script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/html5.js"></script>
    <![endif]-->
    <script>(function () {
            document.documentElement.className = 'js'
        })();</script>
    <?php wp_head(); ?>
</head>

<?php
$rit_custom_class_page = $rit_slider_position = $rit_disible_mr_header = $custom_class_page = $class_header = $slider_position = $body_class = '';
$page_layout = get_theme_mod('rit_page_layout', '1');
$rit_enable_header_top = get_theme_mod('rit_enable_header_top', '1');
$rit_header_position = get_theme_mod('rit_header_position', 'relative');
if(!is_404()) {
    if(get_post_meta(get_the_ID(), 'rit_page_width', true) != '' && get_post_meta(get_the_ID(), 'rit_page_width', true) != 'default'){
        $page_layout = get_post_meta(get_the_ID(), 'rit_page_width', true);
    }
    $rit_custom_class_page = get_post_meta(get_the_ID(), 'rit_custom_class_page', true);
    if(get_post_meta(get_the_ID(), 'rit_enable_header_top', true) != '2' && get_post_meta(get_the_ID(), 'rit_enable_header_top', true) != '') {
        $rit_enable_header_top = get_post_meta(get_the_ID(), 'rit_enable_header_top', true);
    }
    if(get_post_meta(get_the_ID(), 'rit_header_position', true) != '' && get_post_meta(get_the_ID(), 'rit_header_position', true) != 'use-default'){
        $rit_header_position = get_post_meta(get_the_ID(), 'rit_header_position', true);
    }
    $rit_slider_position = get_post_meta(get_the_ID(), 'rit_slider_position', true);
    $rit_disible_mr_header = get_post_meta(get_the_ID(), 'rit_disible_mr_header', true);
}
if ($rit_slider_position) {
    $slider_position = $rit_slider_position;

}
$class_header .= 'header-position-' . esc_attr($rit_header_position);

?>
<?php
    if ($page_layout == 'boxed') {
        $body_class .= 'body-boxed';
    }
    if($rit_custom_class_page){
        $body_class .= ' ' . esc_attr($rit_custom_class_page);
    }
?>

<body <?php body_class(esc_attr($body_class)); ?>>
<?php get_template_part('included/templates/canvas-menu'); ?>
<?php if ($page_layout == 'boxed') { ?>
<div class="container container-page-boxed">
    <?php } ?>
    <div id="page" class="wrapper">
        <!-- Loading Icon -->
        <?php
        if (get_theme_mod('rit_loader_type', '1')) {
            echo '<div class="se-pre-con"><div class="loader"></div></div>';
        }
        ?>
        <!-- Slider Top -->
        <?php if ($slider_position == 'top') { ?>
            <?php
            if (get_theme_mod('rit_enable_slider', '1')) {
                get_template_part('included/slider/slider');
            }
            ?>
        <?php } ?>
        <!-- Header -->
        <header id="masthead" class="site-header clearfix <?php echo esc_attr($class_header); ?>">
            <!-- Header Top -->
            <?php if(isset($rit_enable_header_top) && $rit_enable_header_top == '1') { ?>
                <div id="header-top">
                    <?php get_template_part('included/templates/header/header', 'top'); ?>
                </div>
            <?php } ?>
            <?php get_template_part('included/templates/header/header', '1'); ?>
        </header>
        <!-- Slider Bottom -->
        <?php if ($slider_position == 'bottom' || $slider_position == '') { ?>
            <?php
            if (get_theme_mod('rit_enable_slider', '1')) {
                get_template_part('included/slider/slider');
            }
            ?>
        <?php } ?>

        <!-- Content -->
        <?php
        $class_content = '';
        if ($rit_disible_mr_header == '1') {
            $class_content .= ' no-margin-content';
        }
        ?>

        <div id="content" class="clearfix site-content <?php echo esc_attr($class_content); ?>">
            <div class="container">
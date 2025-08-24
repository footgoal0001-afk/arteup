<?php
/**
 * Created by PhpStorm.
 * User: chinhbeo
 * Date: 5/11/15
 * Time: 10:40 AM
 */

$slider_option = $slider_style = $slider_shortcode  = $slider_category = $rit_custom_title = $rit_disible_title = $rit_poster_image = '';
$slider_style = 'default';
if(!is_404()){
    $slider_option = get_post_meta(get_the_ID(), 'rit_slider_option', true);
    $slider_shortcode = get_post_meta(get_the_ID(), 'rit_shortcode', true);
    $rit_slider_category = get_post_meta(get_the_ID(), 'rit_slider_category', true);
    $rit_poster_image = get_post_meta(get_the_ID(), 'rit_poster_image', true);
    $rit_custom_title = get_post_meta(get_the_ID(), 'rit_custom_title', true);
    $rit_disible_title = get_post_meta(get_the_ID(), 'rit_disible_title', true);
}

?>
<?php if($slider_option != '' && $slider_option != 'none') { ?>
<div class="slider-wrap <?php echo 'slider-' . esc_attr($slider_option); ?>">
    <?php if ($slider_shortcode != '') { ?>
        <?php echo do_shortcode($slider_shortcode); ?>
    <?php } else { ?>
        <div id="slider-owl-carousel" class="rit-owl-carousel" data-mobile="1" data-tablet="2" data-smalldes="3" data-number="3">
            <?php $feat_query = new WP_Query(
                array(
                    'post_type' => 'slider'
                )
            );
            ?>
            <?php $i = 1; if ($feat_query->have_posts()) : while ($feat_query->have_posts()) : $feat_query->the_post();
                $rit_slider_subtitle = get_post_meta(get_the_ID(), 'rit_slider_subtitle', true);
                $rit_slider_feature_img = get_post_meta(get_the_ID(), 'rit_slider_feature_img', true);
                ?>
                <div class="feat-item">
                    <?php if ($rit_slider_feature_img) { ?>
                        <div class="feat-image">
                            <a href="<?php echo esc_url(get_permalink()); ?>"><span class="feat-overlay"></span><?php echo wp_kses(wp_get_attachment_image($rit_slider_feature_img, 'full', false, array( 'class' => 'attachment-full img-responsive' )), array('img'=>array('src'=>array(),'class'=>array(),'alt'=>array(),'width'=>array(),'height'=>array()))); ?></a>
                        </div>
                    <?php } ?>
                </div>
            <?php $i++; endwhile; endif; ?>
        </div>
    <?php } ?>
</div>
<?php } ?>
<?php if(!$rit_disible_title && !is_404() && $rit_poster_image) {
    $style = '';
    if($rit_poster_image){
        $style = wp_get_attachment_url($rit_poster_image);
    }
?>
<div class="rit-cover-wrap" <?php echo ($rit_poster_image) ? 'style="background-image: url('. esc_url($style) .')";' : ''; ?>>
    <div class="container">
        <div class="rit-cover-title al-center">
            <?php if($rit_custom_title) {
                echo '<h2 class="h1">'. esc_html($rit_custom_title) .'</h2>';
            } else {
                echo '<h2 class="h1">'. esc_html(get_the_title(get_the_ID())) .'</h2>';
            } ?>
        </div>
    </div>
</div>
<?php } ?>
<?php
$_is_shop = false;
$_is_product = false;
if(class_exists( 'WooCommerce' )){
    if(is_shop()){
        $_is_shop = true;
    }
    if(is_product()){
        $_is_product = true;
    }
} ?>

<?php if(get_theme_mod('rit_disible_breadcrumb', '1') && !$_is_shop && !$_is_product){ ?>
    <div class="breadcrumbs" xmlns:v="http://rdf.data-vocabulary.org/#">
        <div class="container">
            <?php if(function_exists('bcn_display'))
            {
                bcn_display();
            }?>
        </div>
    </div>
<?php } ?>
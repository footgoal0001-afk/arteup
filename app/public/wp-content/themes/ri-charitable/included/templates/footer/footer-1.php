<?php
$footer_custom_widget = '';
$footer_custom_widget = get_post_meta(get_the_ID(), 'rit_custom_widget_footer', true);
?>
<div id="back-to-top"><i class="fa fa-angle-up"></i></div>
<div id="footer-center" class="clearfix">
    <div class="container footer-center-2">
        <div class="row">
            <?php if($footer_custom_widget == '') { ?>
            <div class="col-sm-3 col-md-3">
                <?php dynamic_sidebar('Footer 1'); ?>
            </div>
            <div class="col-sm-3 col-md-3">
                <?php dynamic_sidebar('Footer 2'); ?>
            </div>
            <div class="col-sm-3 col-md-3">
                <?php dynamic_sidebar('Footer 3'); ?>
            </div>
            <div class="col-sm-3 col-md-3">
                <?php dynamic_sidebar('Footer 4'); ?>
            </div>
            <?php } else { ?>
                <?php
                    $footer_widget = explode(',',$footer_custom_widget);
                    $footer_widget_count = count($footer_widget);
                    foreach($footer_widget as $widget){
                ?>
                <div class="col-sm-<?php echo esc_attr(12 / $footer_widget_count); ?> col-md-<?php echo esc_attr(12 / $footer_widget_count); ?>">
                    <?php dynamic_sidebar(esc_attr($widget)); ?>
                </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>
<?php if(get_theme_mod('rit_enable_copyright', '1')) { ?>
<div class="clearfix" id="coppy-right">
    <div class="container">
        <div class="coppy-right">
            <div class="row">
                <div class="col-sm-7 col-md-7">
                    <?php if (get_theme_mod('rit_copyright_text')) {
                        echo '<p>' . wp_kses(get_theme_mod('rit_copyright_text'), array('a'=>array('href'=>array(),'title'=>array()), 'i'=>array('class'=>array()))) . '</p>';
                    } else {
                        echo '<p>'. wp_kses('&copy; 2015 Made with River Theme. All rights reserved.', 'ri-charitable') .'</p>';
                    } ?>
                </div>
                <div class="col-sm-5 col-md-5">
                    <?php if(function_exists('rit_social')) { ?>
                    <?php echo do_shortcode('[rit_social name="no" icon="yes class="pull-right"]'); ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div><!-- .site-info -->
<?php } ?>
<?php
$rit_static_top_left = get_theme_mod('rit_static_top_left', 'Header Top Left Static');
$rit_static_top_right = get_theme_mod('rit_static_top_right', '');
?>
<div class="container">
    <div class="row">
        <!-- Header Top Left -->
        <?php if ($rit_static_top_left != '') { ?>
            <div class="col-sm-6 col-md-6">
                <div class="header-top-left">
                    <div class="header-top-left-static">
                        <?php echo wp_kses($rit_static_top_left,
                            array(
                                'br' => array(),
                                'span' => array(
                                    'class' => array(),
                                ),
                                'a' => array(
                                    'href' => array(),
                                    'class' => array()
                                ),
                                'i' => array(
                                    'class' => array(),
                                ),
                                'ul' => array(
                                    'class' => array(),
                                ),
                                'li' => array(
                                    'class' => array(),
                                )
                            )); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        <!-- Header Top Right -->
        <div class="col-sm-6 col-md-6">
            <div class="header-top-right pull-right">
                <!-- Header Top Search -->
                <?php if(get_theme_mod('rit_enable_header_top_search', '1')) { ?>
                    <div class="pull-left">
                        <?php get_template_part('included/templates/search', 'mini'); ?>
                        <div class="rit-search visible-sm visible-xs">
                            <a href="#" class="rit-button-search" id="rit-button-search"><i class="fa fa-search"></i></a>
                        </div>
                    </div>
                <?php } ?>
                <!-- Header Top Social -->
                <?php if(get_theme_mod('rit_enable_header_top_social', '1')) { ?>
                    <?php if(function_exists('rit_social')) { ?>
                    <?php echo do_shortcode('[rit_social name="no" icon="yes" class="pull-left"]'); ?>
                    <?php } ?>
                <?php } ?>
                <!-- Header Top Right Static -->
                <?php
                if ($rit_static_top_right != '') {
                    echo '<div class="header-top-right-static pull-left">';
                    echo wp_kses($rit_static_top_right,
                        array(
                            'br' => array(),
                            'span' => array(
                                'class' => array(),
                            ),
                            'a' => array(
                                'href' => array(),
                                'class' => array()
                            ),
                            'i' => array(
                                'class' => array(),
                            ),
                            'ul' => array(
                                'class' => array(),
                            ),
                            'li' => array(
                                'class' => array(),
                            )
                        ));
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>
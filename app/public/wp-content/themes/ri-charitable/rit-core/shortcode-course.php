<?php

$rit_custom_primary_color = get_theme_mod('rit_accent_color', '#32ae8b');
if(get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != ''){
    $rit_custom_primary_color = get_post_meta(get_the_ID(), 'rit_custom_primary_color', true);
}

$args = array(
    'post_type' => 'course',
    'posts_per_page' => ($atts['number'] > 0) ? $atts['number'] : get_option('posts_per_page')
);

if ($atts['course_cat']) {
    $cat = explode(',', $atts['course_cat']);
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'course_category',
            'field' => 'slug',
            'terms' => $cat,
        )
    );
}

$args['paged'] = (get_query_var('paged')) ? get_query_var('paged') : 1;
$the_query = new WP_Query($args);

//class for option columns
$class = $class_wrap = '';
switch ($atts['columns']) {
    case '1':
        $class .= "col-sm-12 col-md-12";
        break;
    case '2':
        $class .= "col-sm-6 col-md-6";
        break;
    case '3':
        $class .= "col-sm-4 col-md-4";
        break;
    case '4':
        $class .= "col-sm-3 col-md-3";
        break;
}

$i = 0;
?>
<div
    class="rit-element-builder rit-element-course rit-course-<?php echo esc_attr($atts['layout']); ?>">
    <?php if ($atts['title']) { ?>
        <h2 class="rit-element-title rit-title-course"><?php echo esc_html($atts['title']); ?></h2>
    <?php } ?>
    <div class="<?php echo 'rit-course-posts' . ' ' . $class_wrap; ?>">
        <div class="row">
            <?php if ($the_query->have_posts()):
                while ($the_query->have_posts()): $the_query->the_post();
                    $rit_current_funding = get_post_meta(get_the_ID(), 'rit_current_funding', true);
                    if($rit_current_funding !=  ''){
                        $rit_current_funding = intval($rit_current_funding);
                    }
                    $rit_fundraising_goal = get_post_meta(get_the_ID(), 'rit_fundraising_goal', true);
                    if($rit_fundraising_goal != ''){
                        $rit_fundraising_goal = intval($rit_fundraising_goal);
                    }
                    $percent = floor(($rit_current_funding * 100) / $rit_fundraising_goal);
                    $exceprt = get_post_meta(get_the_ID(), 'rit_course_shortdes', true);
                    $currency_symbol = get_theme_mod('rit_course_currency_symbol', '$');
                    if(get_post_meta(get_the_ID(), 'rit_currency_symbol', true) != ''){
                        $currency_symbol = get_post_meta(get_the_ID(), 'rit_currency_symbol', true);
                    }
                    $currency_format = get_theme_mod('rit_course_currency_format', '1');
                    if(get_post_meta(get_the_ID(), 'rit_currency_format', true) != '' && get_post_meta(get_the_ID(), 'rit_currency_format', true) != '2'){
                        $currency_format = get_post_meta(get_the_ID(), 'rit_currency_format', true);
                    }
                    ?>
                    <article class="rit-recent-item <?php echo ($i % $atts['columns'] == 0 ? 'clear-left' : ''); ?> <?php echo esc_attr($class); ?>" id="post-<?php the_ID(); ?>">
                        <div class="rit-course-inner">
                            <?php if($atts['layout'] == 'flat') { ?>
                            <div class="post-meta">
                                <h5><a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h5>
                            </div>
                            <?php } ?>
                            <div class="post-image">
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php
                                    $attachments = get_attached_file( get_post_thumbnail_id(get_the_ID()) );
                                    ?>
                                    <?php if(has_post_thumbnail() && $attachments) : ?>
                                        <?php the_post_thumbnail(); ?>
                                    <?php else: ?>
                                        <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                                            <img class="img-placeholder" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="<?php echo esc_html(__('Image Placeholder', 'ri-charitable')); ?>" />
                                        <?php } ?>
                                    <?php endif; ?>
                                </a>
                                <div class="course-percent">
                                    <?php if($atts['layout'] == 'flat') { ?>
                                    <?php echo do_shortcode('[rit_pie_chart content_type="percent" chac_after="%" counter="'. esc_attr($percent) .'" barcolor="'. esc_attr($rit_custom_primary_color) .'" trackcolor="rgba(255,255,255,0.8)" percent="'. esc_attr($percent) .'" linewidth="3" linecap="round" size="80"]'); ?>
                                    <?php } else { ?>
                                    <div class="course-percent-progress" data-percent="<?php echo esc_attr($percent); ?>"><span><small class="rit-counter"><?php echo esc_attr($percent); ?></small> <?php echo esc_html(__('%', 'ri-charitable')); ?></span></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="post-info">
                                <?php if($atts['layout'] == 'boxed') { ?>
                                    <div class="post-meta">
                                        <h5><a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h5>
                                    </div>
                                <?php } ?>
                                <div class="course-raise">
                                    <?php echo esc_html__('Raised: ', 'ri-charitable'); ?>
                                    <span class="number-raise">
                                        <span class="raise"><?php echo ($currency_format == 0 ? esc_html(number_format($rit_current_funding) . $currency_symbol) : esc_html($currency_symbol . number_format($rit_current_funding))) ?></span>
                                        /
                                        <span class="fundraise"><?php echo ($currency_format == 0 ? esc_html(number_format($rit_fundraising_goal) . $currency_symbol) : esc_html($currency_symbol . number_format($rit_fundraising_goal))) ?></span>
                                    </span>
                                </div>
                                <div class="short-des">
                                    <?php
                                    if($exceprt != ''){
                                        echo wp_kses($exceprt, array('br'=>array(), 'strong'=>array(), 'p'=>array()));
                                    } else {
                                        echo wp_kses(rit_charitable_content(40), array(
                                            'p' => array(
                                                'class' => array()
                                            ),
                                            'span' => array(
                                                'class' => array()
                                            ),
                                            'h1' => array(
                                                'class' => array()
                                            ),
                                            'h2' => array(
                                                'class' => array()
                                            ),
                                            'h3' => array(
                                                'class' => array()
                                            ),
                                            'h4' => array(
                                                'class' => array()
                                            ),
                                            'h5' => array(
                                                'class' => array()
                                            ),
                                            'h6' => array(
                                                'class' => array()
                                            ),
                                            'a' => array(
                                                'class' => array(),
                                                'title' => array(),
                                                'href' => array(),
                                            )
                                        ));
                                    }
                                    ?>
                                </div><!-- .entry-content -->
                                <div class="article-meta clearfix">
                                    <?php echo wp_kses(rit_donate_button(), array(
                                        'a' => array(
                                            'class' => array(),
                                            'href' => array(),
                                            'data-id' => array(),
                                            'data-rel' => array(),
                                            'data-val' => array(),
                                        ),
                                        'div' => array(
                                            'id' => array(),
                                            'class' => array(),
                                            'style' => array(),
                                        ),
                                        'span' => array(
                                            'id' => array(),
                                            'class' => array(),
                                        ),
                                        'p' => array(
                                            'id' => array(),
                                            'class' => array(),
                                        ),
                                        'h3' => array(
                                            'id' => array(),
                                            'class' => array(),
                                        ),
                                        'form' => array(
                                            'id' => array(),
                                            'class' => array(),
                                            'method' => array(),
                                            'action' => array(),
                                            'data-ajax' => array(),
                                        ),
                                        'input' => array(
                                            'id' => array(),
                                            'class' => array(),
                                            'type' => array(),
                                            'value' => array(),
                                            'name' => array(),
                                            'placeholder' => array(),
                                        )
                                    )); ?>
                                    <?php
                                        $href_join = vc_build_link( $atts['link_join_us'] );
                                    ?>
                                    <?php if(!empty($href_join['url'])) { ?>
                                        <a class="rit-button rit-button-light-accent" <?php echo ($atts['link_join_us'] && $href_join['target'] ? 'target="'. esc_attr($href_join['target']) .'"' : ''); ?> href="<?php echo ($atts['link_join_us'] != '' ? esc_url($href_join['url']) : '#')?>">
                                            <?php echo ($atts['link_join_us'] && $href_join['title'] ? esc_html($href_join['title']) : esc_html(__('Join Us Now', 'ri-charitable'))); ?>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php $i++; endwhile;
                //paging
                if (function_exists("pagination")) :
                    pagination($args['posts_per_page']);
                endif;
                //end paging
            endif;
            wp_reset_postdata(); ?>
        </div>
    </div>
    <?php
        $href = vc_build_link( $atts['link_see_all'] );
    ?>
    <?php if(!empty($href['url'])) { ?>
        <div class="see-more al-center">
            <a class="link" <?php echo ($atts['link_see_all'] && $href['target'] ? 'target="'. esc_attr($href['target']) .'"' : ''); ?> href="<?php echo ($atts['link_see_all'] != '' ? esc_url($href['url']) : '#')?>">
                <?php echo ($atts['link_see_all'] && $href['title'] ? esc_html($href['title']) : esc_html(__('See all course', 'ri-charitable'))); ?>
                <i class="fa fa-long-arrow-right"></i>
            </a>
        </div>
    <?php } ?>
</div>

<?php

$args = array(
    'post_type' => 'post',
    'posts_per_page' => ($atts['number'] > 0) ? $atts['number'] : get_option('posts_per_page')
);
if ($atts['cat'] != '')
    $args['category_name'] = $atts['cat'];
if ($atts['post_in'] != '')
    $args['post_in'] = $atts['post_in'];
$args['paged'] = (get_query_var('paged')) ? get_query_var('paged') : 1;
$the_query = new WP_Query($args);
//class for option columns
$class = $class_wrap = '';
switch ($atts['columns']) {
    case '1':
        $class .= "col-xs-12 col-md-12";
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
if ($atts['enable_carousel']) {
    $class = 'carousel-item col-sm-12 col-md-12';
    $class_wrap = 'rit-owl-carousel row';
    $data_number = 'data-number=' . esc_attr($atts['columns']) . ' ' . 'data-smalldes=' . esc_attr($atts['column_smalldes']) . ' ' . 'data-tablet=' . esc_attr($atts['column_tablet']) . ' ' . 'data-mobile=' . esc_attr($atts['column_mobile']) . ' ';
}
if($atts['alignment'] == 'center'){
    $class .= ' al-center';
}
$i = 0;
?>
<div
    class="rit-element-builder rit-element-recent <?php echo ($atts['enable_carousel']) ? 'rit-element-slider' : ''; ?>">
    <?php if ($atts['title']) { ?>
        <h2 class="rit-element-title rit-title-recent"><?php echo esc_html($atts['title']); ?></h2>
    <?php } ?>
    <div class="<?php echo 'rit-recent-posts' . ' ' . esc_attr($class_wrap); ?>" <?php echo ($atts['enable_carousel']) ? esc_attr($data_number) : ''; ?>>
        <?php if (!$atts['enable_carousel']) { ?>
        <div class="row">
            <?php } ?>
            <?php if ($the_query->have_posts()):
                while ($the_query->have_posts()): $the_query->the_post();
                    $i++;
                    $icon_thumb = 'fa ';
                    if(has_post_format('gallery')){
                        $icon_thumb .= 'fa-image';
                    } elseif (has_post_format('video')){
                        $icon_thumb .= 'fa-youtube-play';
                    } elseif (has_post_format('audio')){
                        $icon_thumb .= 'fa-music';
                    } else {
                        $icon_thumb .= 'fa-image';
                    }
                    ?>
                    <article class="rit-recent-item <?php echo esc_attr($class); ?>" id="post-<?php the_ID(); ?>">
                        <div class="post-image<?php echo (is_single()) ? ' single-image' : ''; ?>">
                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php
                                $attachments = get_attached_file( get_post_thumbnail_id(get_the_ID()) );
                                if(has_post_thumbnail() && $attachments) { ?>
                                <?php the_post_thumbnail(); ?>
                                <?php if($atts['show_icon_thumb']) { ?>
                                <span class="icon-thumbnail"><i class="<?php echo esc_attr($icon_thumb); ?>"></i></span>
                                <?php } ?>
                                <?php } else { ?>
                                <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                                    <img class="img-placeholder" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="<?php echo esc_html(__('Image Placeholder', 'ri-charitable')); ?>" />
                                <?php } ?>
                                <?php } ?>
                            </a>
                        </div>
                        <div class="post-info">
                            <?php if($atts['show_date']) { ?>
                                <span class="post-date"><span><?php echo esc_html(get_the_date('d M, y')); ?></span></span>
                            <?php } ?>
                            <h5><a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h5>
                            <div class="short-des">
                                <?php
                                $exceprt = get_post_meta(get_the_ID(), 'rit_custom_excerpt', true);
                                if($exceprt != ''){
                                    echo wp_kses($exceprt, array('br'=>array(), 'strong'=>array(), 'p'=>array()));
                                } else {
                                    if($atts['limit'] != ''){
                                        echo wp_kses(rit_charitable_content($atts['limit']), array(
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
                                }

                                ?>
                            </div><!-- .entry-content -->
                            <?php if($atts['view_more']) { ?>
                                <div class="article-meta clearfix">
                                    <a class="readmore" href="<?php echo esc_url(the_permalink()); ?>"><?php echo esc_html(__('Read more', 'ri-charitable')); ?></a>
                                </div>
                            <?php } ?>
                        </div>
                    </article>
                    <?php if ($i % $atts['columns'] == 0): ?>
                    <?php endif; ?>
                <?php endwhile;
                //paging
                if (function_exists("pagination")) :
                    pagination($args['posts_per_page']);
                endif;
                //end paging
            endif;
            wp_reset_postdata(); ?>
            <?php if (!$atts['enable_carousel']) { ?>
        </div>
    <?php } ?>
    </div>
</div>

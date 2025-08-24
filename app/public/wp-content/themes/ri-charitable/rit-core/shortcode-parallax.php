<?php

$parallax_type = $atts['parallax_type'];
$parallax_cat = $atts['parallax_cat'];
$enable_carousel = $atts['enable_carousel'];
$enable_nav = $atts['enable_nav'];
$enable_pager = $atts['enable_pager'];
$title = $atts['title'];
$testimonials_cat = $atts['testimonials_cat'];
$description = $atts['description'];
$link_custom = $atts['link'];
$text_link = $atts['text_link'];
$link_style = $atts['link_style'];
$parallax_style = $atts['parallax_style'];
$parallax_size = $atts['parallax_size'];
$parallax_position = $atts['parallax_position'];
$el_class = $atts['el_class'];

$args = array(
    'post_type' => 'parallax'
);

if ($atts['parallax_cat']) {
    $cat = explode(',', $atts['parallax_cat']);
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'parallax_category',
            'field' => 'slug',
            'terms' => $cat,
        )
    );
}

$args_testimonials = array(
    'post_type' => 'testimonial'
);

if ($atts['testimonials_cat']) {
    $cat = explode(',', $testimonials_cat);
    $args_testimonials['tax_query'] = array(
        array(
            'taxonomy' => 'testimonial_category',
            'field' => 'slug',
            'terms' => $cat,
        )
    );
}

$the_query = new WP_Query($args);
$the_query_testimonial = new WP_Query($args_testimonials);
$class = 'parralax-style-' . $parallax_style . ' parralax-position-' . $parallax_position . ' parralax-size-' . $parallax_size . ' parralax-' . $parallax_type . ' ';
if($enable_carousel){
    $class .= 'rit-element-slider';
}

$i = 0;
?>
<div
    class="rit-element-builder rit-element-parallax <?php echo $class; ?>">
        <div class="rit-parallax-wrap">
            <div class="parallax-content">
                <?php if ($parallax_type == "post_type") { ?>
                <ul data-nav="<?php echo ($enable_nav == 1 ? 'true' : 'false'); ?>" data-pager="<?php echo ($enable_pager == 1 ? 'true' : 'false'); ?>" data-number="1" data-smalldes="1" data-tablet="1" data-mobile="1" class="parallax-list <?php echo ($enable_carousel) ? 'rit-owl-carousel' : ''; ?>">
                    <?php if ($the_query->have_posts()):
                        while ($the_query->have_posts()): $the_query->the_post();
                            $i++;
                            $link = get_post_meta(get_the_ID(), 'rit_parallax_link', true);
                            $link_text = get_post_meta(get_the_ID(), 'rit_parallax_text', true);
                            ?>
                            <li class="parallax-item">
                                <h3 class="title-parallax"><?php echo esc_html(the_title()); ?></h3>
                                <?php echo the_content(); ?>
                                <a class="rit-button rit-button-light-white" href="<?php echo ($link) ? esc_url($link) : esc_url(the_permalink()); ?>"><?php echo ($link_text) ? esc_html($link_text) : esc_html(__('Read More', 'ri-charitable')); ?></a>
                            </li>
                        <?php endwhile;
                        //paging
                        if (function_exists("pagination")) :
                            pagination($args['posts_per_page']);
                        endif;
                        //end paging
                    endif;
                    wp_reset_postdata();
                    echo '</ul>';
                    } elseif ($parallax_type == 'custom') {
                        ?>
                        <?php if($title) { ?>
                        <h3 class="title-parallax"><?php echo $title; ?></h3>
                        <?php } if($description) { ?>
                        <p><?php echo $description; ?></p>
                        <?php } if($text_link){ ?>
                        <a href="<?php echo ($link_custom) ? esc_url($link_custom) : '#'; ?>" class="rit-button rit-button-<?php echo $link_style; ?>"><?php echo ($text_link) ? esc_html($text_link) : ''; ?></a>
                        <?php } ?>

                    <?php } else { ?>
                        <ul data-nav="<?php echo ($enable_nav == 1 ? 'true' : 'false'); ?>" data-pager="<?php echo ($enable_pager == 1 ? 'true' : 'false'); ?>" data-number="1" data-smalldes="1" data-tablet="1" data-mobile="1" class="parallax-list <?php echo ($enable_carousel) ? 'rit-owl-carousel' : ''; ?>">
                        <?php if ($the_query_testimonial->have_posts()):
                            while ($the_query_testimonial->have_posts()): $the_query_testimonial->the_post();
                                $i++;
                                $avatar = get_post_meta(get_the_ID(), 'rit_testimonial_avatar', true);
                                $attachments = get_attached_file( $avatar );
                                $testimonial = get_post_meta(get_the_ID(), 'rit_testimonial', true);
                                $name = get_post_meta(get_the_ID(), 'rit_testimonial_name', true);
                                $position = get_post_meta(get_the_ID(), 'rit_testimonial_position', true);
                                ?>
                                <li class="parallax-item testimonial-item">
                                    <?php if($avatar && $attachments) {
                                        $avatar_url = wp_get_attachment_url($avatar);
                                        ?>
                                        <p class="custom-avatar"><img class="img-responsive img-circle" src="<?php echo esc_url($avatar_url); ?>" alt="Avatar" /></p>
                                    <?php } else { ?>
                                        <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                                            <p class="custom-avatar"><img class="img-responsive img-circle" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="Avatar Placeholder" /></p>
                                        <?php } ?>
                                    <?php } ?>
                                    <?php if($testimonial != '') { ?>
                                        <p class="custom-text"><?php echo wp_kses($testimonial,array('br' => array())); ?></p>
                                    <?php } ?>
                                    <?php echo do_shortcode('[rit_divider width="65" height="2" bgcolor="#ffffff" margin="23px auto 22px"]'); ?>
                                    <?php if($name != '' || $position != '') { ?>
                                        <p class="custom-info">
                                            <?php if($name != '') { ?>
                                                <span class="name"><?php echo esc_html($name); ?></span>
                                            <?php } ?>
                                            <?php if($position != '') { ?>
                                                <span class="position"><?php echo esc_html($position); ?></span>
                                            <?php } ?>
                                        </p>
                                    <?php } ?>
                                </li>
                            <?php endwhile;
                            //paging
                            if (function_exists("pagination")) :
                                pagination($args['posts_per_page']);
                            endif;
                            //end paging
                        endif;
                        wp_reset_postdata();
                        ?>
                        </ul>
                    <?php } ?>
            </div>
        </div>
</div>
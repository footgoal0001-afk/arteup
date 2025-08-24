<?php
/**
 * Plugin Name: Latest Posts Widget
 */

add_action( 'widgets_init', 'rit_latest_news_load_widget' );

function rit_latest_news_load_widget() {
    register_widget( 'rit_latest_news_widget' );
}

class rit_latest_news_widget extends WP_Widget {

    /**
     * Widget setup.
     */
    function __construct() {
        /* Widget settings. */
        $widget_ops = array( 'classname' => 'rit_latest_news_widget', 'description' => esc_html__('A widget that displays your latest posts from all categories or a certain', 'ri-charitable') );

        /* Widget control settings. */
        $control_ops = array( 'width' => 250, 'height' => 350, 'id_base' => 'rit_latest_news_widget' );

        /* Create the widget. */
        parent::__construct( 'rit_latest_news_widget', esc_html__('RIT: Latest Posts', 'ri-charitable'), $widget_ops, $control_ops );
    }

    /**
     * How to display the widget on the screen.
     */
    function widget( $args, $instance ) {
        extract( $args );

        /* Our variables from the widget settings. */
        $title = apply_filters('widget_title', $instance['title'] );
        $categories = $instance['categories'];
        $number = $instance['number'];


        $query = array('showposts' => $number, 'nopaging' => 0, 'post_status' => 'publish', 'ignore_sticky_posts' => 1, 'cat' => $categories);

        $loop = new WP_Query($query);
        if ($loop->have_posts()) :

            /* Before widget (defined by themes). */
            echo wp_kses($before_widget, array('aside'=>array('id'=>array(), 'class'=>array())));

            /* Display the widget title if one was input (before and after defined by themes). */
            if ( $title )
                echo wp_kses($before_title, array('h2'=>array('class'=>array()))) . esc_html($title) . wp_kses($after_title, array('h2'=>array()));

            ?>
            <ul class="recent-post-widgets">

            <?php  while ($loop->have_posts()) : $loop->the_post(); ?>

            <li>

                <div class="side-item row">

                    <?php if (  (function_exists('has_post_thumbnail')) && (has_post_thumbnail())  ) : ?>
                        <div class="side-image col-sm-5 col-md-5">
                            <a class="pl0" href="<?php echo esc_url(get_permalink()); ?>">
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
                        </div>
                    <?php endif; ?>
                    <div class="side-item-text col-sm-7 col-md-7 pl0">
                        <h4><a class="pl0" href="<?php echo esc_url(get_permalink()); ?>" rel="<?php echo esc_html__('bookmark', 'ri-charitable'); ?>" title="<?php echo esc_html__('Permanent Link:', 'ri-charitable'); ?> <?php the_title(); ?>"><?php the_title(); ?></a></h4>
                        <span class="side-item-meta"><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                    </div>
                </div>

            </li>

        <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>

        </ul>

        <?php

        /* After widget (defined by themes). */
        echo wp_kses($after_widget, array('aside'=>array()));
    }

    /**
     * Update the widget settings.
     */
    function update( $new_instance, $old_instance ) {
        $instance = $old_instance;

        /* Strip tags for title and name to remove HTML (important for text inputs). */
        $instance['title'] = strip_tags( $new_instance['title'] );
        $instance['categories'] = $new_instance['categories'];
        $instance['number'] = strip_tags( $new_instance['number'] );

        return $instance;
    }


    function form( $instance ) {

        /* Set up some default widget settings. */
        $defaults = array( 'title' => esc_html__('Latest Posts', 'ri-charitable'), 'number' => 5, 'categories' => '');
        $instance = wp_parse_args( (array) $instance, $defaults ); ?>

        <!-- Widget Title: Text Input -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>"><?php esc_html(esc_html_e('Title:', 'ri-charitable')); ?></label>
            <input  type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" value="<?php echo esc_attr($instance['title']); ?>"  />
        </p>

        <!-- Category -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('categories')); ?>"><?php echo esc_html(__('Filter by Category:', 'ri-charitable')); ?></label>
            <select id="<?php echo esc_attr($this->get_field_id('categories')); ?>" name="<?php echo esc_attr($this->get_field_name('categories')); ?>" class="widefat categories" style="width:100%;">
                <option value='all' <?php if ('all' == $instance['categories']) echo 'selected="selected"'; ?>><?php echo esc_html(__('All categories', 'ri-charitable')); ?></option>
                <?php $categories = get_categories('hide_empty=0&depth=1&type=post'); ?>
                <?php foreach($categories as $category) { ?>
                    <option value='<?php echo esc_attr($category->term_id); ?>' <?php if ($category->term_id == $instance['categories']) echo 'selected="selected"'; ?>><?php echo esc_html($category->cat_name); ?></option>
                <?php } ?>
            </select>
        </p>

        <!-- Number of posts -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>"><?php esc_html_e('Number of posts to show:', 'ri-charitable'); ?></label>
            <input  type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" value="<?php echo esc_attr($instance['number']); ?>" size="3" />
        </p>


    <?php
    }
}

?>
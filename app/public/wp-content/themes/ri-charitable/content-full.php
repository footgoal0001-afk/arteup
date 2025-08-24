<article class="rit-news-item col-sm-12 col-md-12" id="post-<?php the_ID(); ?>">
    <?php if(has_post_format('gallery')) : ?>
        <?php $images = get_post_meta( get_the_ID(), '_format_gallery_images', true ); ?>
        <?php if($images) : ?>
            <div class="post-image">
                <ul class="bxslider">
                    <?php foreach($images as $image) : ?>

                        <?php $the_image = wp_get_attachment_image_src( $image, 'full-thumb' ); ?>
                        <?php $the_caption = get_post_field('post_excerpt', $image); ?>
                        <li><img src="<?php echo esc_url($the_image[0]); ?>" <?php if($the_caption) : ?>title="<?php esc_attr($the_caption); ?>"<?php endif; ?> /></li>

                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    <?php elseif(has_post_format('video')) : ?>

        <div class="post-image">
            <?php $sp_video = get_post_meta( get_the_ID(), '_format_video_embed', true ); ?>
            <?php if(wp_oembed_get( $sp_video )) : ?>
                <?php echo wp_oembed_get($sp_video); ?>
            <?php else : ?>
                <?php echo esc_html($sp_video); ?>
            <?php endif; ?>
        </div>

    <?php elseif(has_post_format('audio')) : ?>

        <div class="post-image audio">
            <?php $sp_audio = get_post_meta( get_the_ID(), '_format_audio_embed', true ); ?>
            <?php if(wp_oembed_get( $sp_audio )) : ?>
                <?php echo wp_oembed_get($sp_audio); ?>
            <?php else : ?>
                <?php echo esc_html($sp_audio); ?>
            <?php endif; ?>
        </div>

    <?php else : ?>

    <div class="post-image">
        <a href="<?php echo esc_url(get_permalink()); ?>">
            <?php
            $attachments = get_attached_file( get_post_thumbnail_id(get_the_ID()) );
            ?>
            <?php if(has_post_thumbnail() && $attachments) : ?>
                <?php the_post_thumbnail('full'); ?>
            <?php else: ?>
                <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                    <img class="img-placeholder" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="<?php echo esc_html(__('Image Placeholder', 'ri-charitable')); ?>" />
                <?php } ?>
            <?php endif; ?>
        </a>
    </div>

    <?php endif; ?>

    <div class="rit-news-inner">
        <div class="article-meta clearfix">
            <span class="post-cat pull-left"><?php echo wp_kses(rit_charitable_get_category(', '), array('a' => array('href' => array(), 'title' => array()))); ?></span>
            <span class="separator pull-left">|</span>
            <span class="post-date pull-left"><?php echo esc_html(get_the_date('M j, Y')); ?></span>

        </div>
        <?php if (get_theme_mod('rit_enable_page_heading', '1')) { ?>
            <header class="entry-header">
                <?php
                    the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="'. esc_html__('bookmark', 'ri-charitable') .'">', esc_url(get_permalink())), '</a></h2>');
                ?>
            </header><!-- .entry-header -->
        <?php } ?>
        <div class="entry-content al-left">
            <?php
                echo wp_kses(rit_charitable_content(35), array(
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
            ?>
            <span class="readmore clearfix">
            <a href="<?php echo esc_url(the_permalink()); ?>"><?php echo esc_html(__('Read more', 'ri-charitable')); ?></a>
        </span>
        </div>
        <!-- .entry-content -->
    </div>
</article>
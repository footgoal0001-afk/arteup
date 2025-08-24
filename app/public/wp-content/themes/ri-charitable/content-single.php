<?php
/**
 * The default template for displaying content
 *
 * Used for both single and index/archive/search.
 *
 * @package WordPress
 * @subpackage ri-charitable
 * @since ri-charitable 1.0
 */
?>

<?php
$rit_author_info = get_post_meta(get_the_ID(), 'rit_author_info', true);
$rit_related_articles = get_post_meta(get_the_ID(), 'rit_related_articles', true);
?>

<article id="post-<?php the_ID(); ?>" <?php (is_single()) ? post_class() : post_class('post-item'); ?>>

    <?php if(has_post_format('gallery')) : ?>

        <?php $images = get_post_meta( get_the_ID(), '_format_gallery_images', true ); ?>

        <?php if($images) : ?>
            <div class="post-image<?php echo (is_single()) ? ' single-image' : ''; ?>">
                <ul class="bxslider">
                    <?php foreach($images as $image) : ?>

                        <?php $the_image = wp_get_attachment_image_src( $image, 'full-thumb' ); ?>
                        <?php $the_caption = get_post_field('post_excerpt', $image); ?>
                        <li><img src="<?php echo esc_url($the_image[0]); ?>" <?php if($the_caption) : ?>title="<?php echo esc_attr($the_caption); ?>"<?php endif; ?> /></li>

                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    <?php elseif(has_post_format('video')) : ?>

        <div class="post-image<?php echo (is_single()) ? ' single-video' : ''; ?>">
            <?php $sp_video = get_post_meta( get_the_ID(), '_format_video_embed', true ); ?>
            <?php if(wp_oembed_get( $sp_video )) : ?>
                <?php echo wp_oembed_get($sp_video); ?>
            <?php else : ?>
                <?php echo esc_html($sp_video); ?>
            <?php endif; ?>
        </div>

    <?php elseif(has_post_format('audio')) : ?>

        <div class="post-image audio<?php echo (is_single()) ? ' single-audio' : ''; ?>">
            <?php $sp_audio = get_post_meta( get_the_ID(), '_format_audio_embed', true ); ?>
            <?php if(wp_oembed_get( $sp_audio )) : ?>
                <?php echo wp_oembed_get($sp_audio); ?>
            <?php else : ?>
                <?php echo esc_html($sp_audio); ?>
            <?php endif; ?>
        </div>

    <?php else : ?>

        <?php if(has_post_thumbnail()) : ?>
            <div class="post-image<?php echo (is_single()) ? ' single-image' : ''; ?>">
                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_post_thumbnail('full-thumb'); ?></a>
            </div>
        <?php else: ?>
            <div class="post-image<?php echo (is_single()) ? ' single-image' : ''; ?>">
                <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                    <img class="img-placeholder" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="<?php echo esc_html(__('Image Placeholder', 'ri-charitable')); ?>" />
                <?php } ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <div class="rit-news-inner">
        <div class="article-meta clearfix">
            <span class="post-cat pull-left"><?php echo wp_kses(rit_charitable_get_category(', '), array('a' => array('href' => array(), 'title' => array()))); ?></span>
            <span class="separator pull-left">/</span>
            <span class="post-date pull-left"><?php echo esc_html(get_the_date('M j, Y')); ?></span>
        </div>
        <?php if (get_theme_mod('rit_enable_page_heading', '1')) { ?>
            <header class="entry-header">
                <?php
                if (is_single()) :
                    the_title('<h1 class="entry-title">', '</h1>');
                else :
                    the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="'. esc_html__('bookmark', 'ri-charitable') .'">', esc_url(get_permalink())), '</a></h2>');
                endif;
                ?>
            </header><!-- .entry-header -->
        <?php } ?>
        <div class="entry-content al-left">
            <?php
            the_content();
            ?>
        </div>
    </div>

    <?php
    // Author bio.
    if (is_single()) :
        get_template_part('included/templates/tag');
//            get_template_part('included/templates/post_pagination');
        get_template_part('included/templates/share');
        if(isset($rit_author_info) && $rit_author_info == 1){
            get_template_part('included/templates/about_author');
        }
        if(isset($rit_related_articles) && $rit_related_articles == 1){
            get_template_part('included/templates/related_posts');
        }
    endif;
    ?>

</article><!-- #post-## -->

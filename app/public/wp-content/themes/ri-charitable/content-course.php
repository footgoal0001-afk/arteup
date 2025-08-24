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
$rit_date_post = get_the_date("Y-m-d");
$rit_date       =date("Y-m-d");

$rit_date_start = get_post_meta(get_the_ID(), 'rit_date_start', true);
if(empty($rit_date_start)){
    $rit_date_start=$rit_date_post;
}

$rit_date1=date_create($rit_date_start);
$rit_date2=date_create($rit_date);
$rit_diff=date_diff($rit_date1,$rit_date2);

$rit_day=$rit_diff->format("%a");

?>
<?php

$rit_author_info = get_post_meta(get_the_ID(), 'rit_author_info', true);
$rit_related_articles = get_post_meta(get_the_ID(), 'rit_related_articles', true);


$rit_current_funding = get_post_meta(get_the_ID(), 'rit_current_funding', true);
if($rit_current_funding !=  ''){
    $rit_current_funding = intval($rit_current_funding);
}
$rit_fundraising_goal = get_post_meta(get_the_ID(), 'rit_fundraising_goal', true);
if($rit_fundraising_goal != ''){
    $rit_fundraising_goal = intval($rit_fundraising_goal);
}
$percent = floor(($rit_current_funding * 100) / $rit_fundraising_goal);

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

    <div class="post-image<?php echo (is_single()) ? ' single-image' : ''; ?>">
        <a href="<?php echo esc_url(get_permalink()); ?>">
            <?php
            $attachments = get_attached_file( get_post_thumbnail_id(get_the_ID()) );
            ?>
            <?php if(has_post_thumbnail() && $attachments) : ?>
                <?php the_post_thumbnail('full-thumb'); ?>
            <?php else: ?>
                <?php if(get_theme_mod('rit_enable_place_holder', '1') == 1) { ?>
                    <img class="img-placeholder" src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>" alt="<?php echo esc_html(__('Image Placeholder', 'ri-charitable')); ?>" />
                <?php } ?>
            <?php endif; ?>
        </a>
    </div>

    <?php endif; ?>

    <div class="rit-news-inner post-course ">
        <div class="article-meta clearfix">
            <span class="post-cat pull-left">
            <?php echo wp_kses(get_the_term_list(get_the_ID(), 'course_category', ' ', ' - ', ' '), array('a'=>array('href'=>array(),'title'=>array()))); ?>
            </span>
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
        <div class="rit-course-boxed clearfix">
            <div class="course-percent">
                    <div class="course-percent-progress" data-percent="<?php echo esc_attr($percent); ?>"><span><small class="rit-counter"><?php echo esc_attr($percent); ?></small> <?php echo esc_html(__('%', 'ri-charitable')); ?></span></div>
            </div>
        </div>
        <div class="ground-meta-course">
            <div class="course-raise">
                <?php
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
                <?php echo esc_html(__('Raised: ', 'ri-charitable')); ?>
                <span class="number-raise">
                    <span class="raise"><?php echo ($currency_format == 0 ? esc_html(number_format($rit_current_funding) . $currency_symbol) : esc_html($currency_symbol . number_format($rit_current_funding))) ?></span>
                    /
                    <span class="fundraise"><?php echo ($currency_format == 0 ? esc_html(number_format($rit_fundraising_goal) . $currency_symbol) : esc_html($currency_symbol . number_format($rit_fundraising_goal))) ?></span>
                </span>
            </div>
            <div class="rit-course-date clearfix">
                <?php echo esc_html(__('Campaign Duration: ', 'ri-charitable')); ?>
                <span>
                    <?php echo esc_html($rit_day);?>
                    <?php echo esc_html(__('Days', 'ri-charitable')); ?>
                </span>
            </div>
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
                <?php if(get_theme_mod('rit_become_volunteer', '#')) { ?>
                <a href="<?php echo esc_url(get_theme_mod('rit_become_volunteer', '#')); ?>" class="rit-button rit-button-light-accent hidden"><?php echo esc_html(__('become a volunteer', 'ri-charitable')); ?></a>
                <?php } ?>
            </div>
        </div>
        <div class="entry-content al-left">
            <?php
            the_content();
            ?>
        </div>
    </div>
<!--    --><?php
//    // Author bio.
//    if (is_single()) :
//        get_template_part('included/templates/tag');
////            get_template_part('included/templates/post_pagination');
//        get_template_part('included/templates/share');
//        if(isset($rit_author_info) && $rit_author_info == 1){
//            get_template_part('included/templates/about_author');
//        }
//        if(isset($rit_related_articles) && $rit_related_articles == 1){
//            get_template_part('included/templates/related_posts');
//        }
//    endif;
//    ?>

</article><!-- #post-## -->

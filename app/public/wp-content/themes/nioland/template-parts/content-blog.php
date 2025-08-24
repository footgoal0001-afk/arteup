<?php
/*
**=======================================
** nioland Default Blog Content
**=======================================
*/
$featured_img_url = get_the_post_thumbnail_url($post->ID, 'full'); 
$post_video_link_get = '';
$post_video_link = get_post_meta(get_the_ID() , 'post_video_link', true);
if(!empty($post_video_link)):
$post_video_link_get = $post_video_link;
else:
$post_video_link_get = esc_html('https://youtu.be/FHXTWNpZxq4' , 'nioland');
endif;
$cat_enable =   get_nioland_option('cat_enable');
$excerpt_enable =    get_nioland_option('excerpt_enable');
$authour_image_enable =   get_nioland_option('authour_image_enable');
$authour_name_enable =    get_nioland_option('authour_name_enable');
$date_enable =    get_nioland_option('date_enable');
$comment_enable =   get_nioland_option('comment_enable');
?>
<div <?php post_class('col-xl-12'); ?>>
<div class="blog style_one list_view <?php if(!empty($featured_img_url)): ?>yes_image<?php endif; ?>">
    <?php if(!empty($featured_img_url)): ?>
      <div class="card-image mb-4">
      <?php if(get_post_meta(get_the_ID() , 'post_video_enable', true) == true): ?>
      <a href="<?php echo esc_url($post_video_link); ?>" class="lightbox-image blog_video">
        <i class="fa fa-play"></i>
      </a>
      <?php endif; ?>
        <a href="<?php echo esc_url(get_permalink()); ?>">
          <img class="card-img" src="<?php echo esc_url($featured_img_url); ?>" alt="<?php the_title(); ?>" />
        </a>
      </div>
    <?php endif; ?>
    <div class="card-content">
      <?php if($cat_enable == true): ?>
      <?php do_action('nioland_theme_blog_category'); ?>
      <?php endif; ?>
    <?php the_title( '<h5 class="title_28"  data-splitting><a href="' .  esc_url(get_permalink()) . '" rel="bookmark">', '</a></h5>' ); ?>
    <?php if($excerpt_enable == true): ?>
      <?php $excerpt = ''; ?>
      <?php if(has_excerpt()): ?>
      <p>
        <?php $excerpt = wp_strip_all_tags(wp_trim_words(get_the_excerpt() , 10)); ?>
        <?php echo esc_attr($excerpt); ?>
      </p>
      <?php endif; ?>
      <?php endif; ?>
      <?php if($authour_image_enable == true || $authour_name_enable == true || $comment_enable == true || $date_enable == true): ?>
      <div class="media-group align-items-center pt-3">
      <?php if($authour_image_enable == true): ?>
        <?php echo get_avatar( get_the_author_meta( 'ID' ), apply_filters( 'nioland-authour', 100 )); ?> 
        <?php endif; ?>
        <div class="media-text">
        <?php if($authour_name_enable == true): ?>
          <span class="lead-text"><?php the_author(); ?></span>
          <?php endif; ?>
          <?php if($comment_enable == true || $date_enable == true): ?>
          <ul class="nk-list-meta smaller">
          <?php if($date_enable == true): ?>
            <li><?php do_action('nioland_theme_blog_time'); ?></li>
            <?php endif; ?>
            <?php if($comment_enable == true): ?>
            <li><?php do_action('nioland_theme_blog_comments'); ?></li>
            <?php endif; ?>
          </ul>
          <?php endif; ?>
        </div>
    
      </div>
      <?php endif; ?>
    </div>
</div>
</div>
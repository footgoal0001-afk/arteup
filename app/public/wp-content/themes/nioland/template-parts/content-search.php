<?php
/*
**=======================================
** Nioland Search Content
**=======================================
*/
$featured_img_url = get_the_post_thumbnail_url($post->ID, 'full'); 
$myexcerpt = wp_trim_words(get_the_excerpt());  
$mycontent = wp_trim_words(get_the_content());  
?>
<div <?php post_class('col-xl-12'); ?>>
  <article class="blog style_one list_view" id="post-<?php esc_attr(the_ID()); ?>">
  <?php do_action('nioland_theme_blog_category'); ?>
    <div class="card-content">
      <?php the_title( '<div class="title_20"><a href="' .  esc_url(get_permalink()) . '" rel="bookmark">', '</a></div>' ); ?>
      <?php if(get_nioland_option('excerpt_enable') == true): ?>
      <?php $excerpt = ''; ?>
      <?php if(has_excerpt()): ?>
      <p>
        <?php $excerpt = wp_strip_all_tags(wp_trim_words(get_the_excerpt() , 10)); ?>
        <?php echo esc_attr($excerpt); ?>
      </p>
      <?php endif; ?>
      <?php endif; ?>
      <div class="media-group align-items-center pt-3">
        <?php echo get_avatar( get_the_author_meta( 'ID' ), apply_filters( 'nioland-authour', 100 )); ?> 
        <div class="media-text">
          <span class="lead-text"><?php the_author(); ?></span>
          <ul class="nk-list-meta smaller">
            <li><?php do_action('nioland_theme_blog_time'); ?></li>
            <li><?php do_action('nioland_theme_blog_comments'); ?></li>
          </ul>
        </div>
      </div>
      </div>
  </article>
</div>
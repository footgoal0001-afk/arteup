<?php
/*
**================================
** Nioland Related Posts
**================================
*/  
add_action('nioland_custom_relatedposts' , 'nioland_related_posts');
function  nioland_related_posts() { 
  $post_id = get_the_ID();
  $cat_ids = array();
  $categories = get_the_category( $post_id );
  if(!empty($categories) && is_wp_error($categories)):
    foreach($categories as $category):
      array_push($cat_ids, $category->term_id);
    endforeach;
  endif;
  $relate_post = get_nioland_option('related_post_count');
  if(!empty($relate_post)){
    $relate_post = $relate_post;
  }
  else{
    $relate_post = '3';
  }
  $current_post_type = get_post_type($post_id);
  $query_args = array( 
    'category__in'   => $cat_ids,
    'post_type'      => $current_post_type,
    'post_not_in'    => array($post_id),
    'posts_per_page'  => $relate_post
  );  
  $related_post_query = new WP_Query( $query_args ); 
  $related_post_title = get_nioland_option('related_post_title');
?>
<section class="related_post pb-5 pt-2 position_two"> 
      <h2 class="title_no_a_30 pt-3 pb-3">
        <?php if(!empty($related_post_title)){ echo esc_html($related_post_title);} else{echo esc_html__('Related Posts' , 'nioland'); } ?>
      </h2> 
    <div class="theme_carousel owl-theme owl-carousel" data-options='{"loop": true , "margin": 30, "autoheight":true, "lazyload":true, "nav": true, "dots": false, "autoplay": false, "autoplayTimeout": 6000,  "smartSpeed": 300, "responsive":{ "0" :{ "items": "1" }, "320" :{ "items" : "1" }, "500" :{ "items" : "1" }, "768" :{ "items" : "2" } , "992":{ "items" : "2" }, "1200":{ "items" : "3" }}}'>
        <?php if($related_post_query->have_posts()):
        while($related_post_query->have_posts()): $related_post_query->the_post();
        global $post;
        $featured_img_url = get_the_post_thumbnail_url($post->ID, 'full'); 
        $post_video_link_get = '';
        $post_video_link = get_post_meta(get_the_ID() , 'post_video_link', true);
        if(!empty($post_video_link)):
        $post_video_link_get = $post_video_link;
        else:
        $post_video_link_get = esc_html('https://youtu.be/FHXTWNpZxq4' , 'nioland');
        endif;
        ?> 
    <div class="blog style_one <?php if(!empty($featured_img_url)): ?>yes_image<?php endif; ?>">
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
      <?php do_action('nioland_theme_blog_category'); ?> 
    <?php the_title( '<h5 class="title_20"  data-splitting><a href="' .  esc_url(get_permalink()) . '" rel="bookmark">', '</a></h5>' ); ?> 
      <?php $excerpt = ''; ?>
      <?php if(has_excerpt()): ?>
      <p>
        <?php $excerpt = wp_strip_all_tags(wp_trim_words(get_the_excerpt() , 10)); ?>
        <?php echo esc_attr($excerpt); ?>
      </p>
      <?php endif; ?> 
    </div>
</div>  
<?php endwhile; 
    // Restore original Post Data
    wp_reset_postdata();
    endif;
    ?> 
    </div>  
</section><!-- End. section__stories -->
<?php
}
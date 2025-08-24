<?php
/*
**============================== 
**  nioland Single Page Content
**==============================
*/
$extra_class = 'blog_single_content';
$post_sub_title = get_post_meta(get_the_ID() , 'page_header_title', true);
$allowed_tags = wp_kses_allowed_html('post'); 
$blog_single_type =  get_nioland_option('blog_single_type');
$share_disable =   get_nioland_option('share_disable');
$authour_detail_disable =   get_nioland_option('authour_detail_disable');
$next_prev_enable =  get_nioland_option('next_prev_enable');
$bcategory_enable =  get_nioland_option('bcategory_enable');
$feature_image_enable =   get_nioland_option('feature_image_enable');
$relatedpost_enable =   get_nioland_option('relatedpost_enable');
?>
<section id="post-<?php esc_attr(the_ID()); ?>" <?php esc_attr(post_class($extra_class)); ?>>
<?php if($blog_single_type == 'single_stye_one' && !nioland_get_post_single() == 'single_stye_one'): ?>
  <?php if($feature_image_enable == true): ?>
  <?php if(has_post_thumbnail()): ?>
    <div class="single-thumbnail">
      <?php the_post_thumbnail(array(770,400)); ?>
    </div>
    <?php endif;?>
  <?php endif; ?>
  <?php endif; ?>
  <div class="single_content_upper">  
    <div class="post_single_content">
      <?php the_content(); ?>
      <div class="clearfix"></div>
      <?php wp_link_pages(); ?>
    </div> 
  <div class="single_content_lower">
  <?php if($bcategory_enable == true): ?>
    <?php do_action('nioland_theme_blog_tags_and_cat');?>
    <?php endif;?>
    <?php if(!class_exists('Nioland_Addons')): do_action('nioland_theme_blog_tags_and_catbefore'); endif;?>
    <?php if($share_disable == true): ?>
      <?php do_action('nioland_theme_blog_share'); ?>
    <?php endif;?>
  
      <?php if($authour_detail_disable == true): ?>
        <?php do_action('nioland_theme_authour_details'); ?>
      <?php endif;?>
  
    <?php if($next_prev_enable == true):
       do_action('nioland_custom_pagination_width_img'); 
    endif;?>
    <?php if($relatedpost_enable == true){
      do_action('nioland_custom_relatedposts');
      }
    ?>
    <?php // If comments are open or we have at least one comment, load up the comment template
	    if(comments_open() || get_comments_number()):
		    comments_template();
	    endif;
	  ?>
  </div>
  </div>
</section>
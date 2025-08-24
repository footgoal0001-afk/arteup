<?php
/*
**============================== 
** nioland Default Page Header
**==============================
*/
add_action('nioland_dafalut_page_header_blog',  'nioland_page_header_blog');
function  nioland_page_header_blog() {   
  if(!nioland_has_page_header()){
    return '';
  }  
  $page_header_alignment = get_nioland_option('page_header_alignment');
 
  $title_text = get_post_meta(get_the_ID() , 'page_header_title', true);
  // blog single 
  $blog_single_type =  get_nioland_option('blog_single_type');  
  $breadcrumb_enable =  get_nioland_option('breadcrumb_enable');  
  $feature_image_enable = get_nioland_option('feature_image_enable'); 
  if($blog_single_type == 'single_stye_two' || nioland_get_post_single() == 'single_stye_two'):
  ?>  
    <section class="page_header_blog_two  <?php echo esc_attr($page_header_alignment); ?> <?php if(!empty($title_text)): ?> enabled_custom_title <?php endif; ?>">
    <div class="container">
            <div class="row">
              
            <div class="col-lg-10 m-auto"> 
              <ul class="mets">
              <li><?php  do_action('nioland_theme_blog_time'); ?></li>
              <li><?php do_action('nioland_theme_blog_comments'); ?></li>
              </ul> 
            </div>
              <div class="col-md-10 m-auto">
              <div class="banner_title_inner">
                  <div class="title title_no_a_32">
                  <?php the_archive_title('<span class="main_tit">', '</span>'); ?>
                  <?php if(!empty($title_text)): ?>
                      <small class="extra_tit"> <?php echo do_shortcode(wp_kses($title_text , wp_kses_allowed_html('post'))); ?> </small>
                  <?php endif; ?>
                  </div>
                </div>
              </div>
              <?php if($breadcrumb_enable == true): ?>
              <div class="col-lg-10 m-auto nioland"> 
                  <?php do_action('nioland_custom_breadcrumb'); ?>
                </div>
              <?php endif; ?> 
              <?php if($feature_image_enable == true): ?>
                <?php if(has_post_thumbnail()): ?>
                  <div class="col-lg-12"> 
                      <div class="single-thumbnail">
                        <?php the_post_thumbnail(array(770,400)); ?>
                      </div> 
                    </div>
                <?php endif;?>
              <?php endif; ?> 
            </div>
            </div>
      </section>
    <?php else: ?>
      <section class="page_header_default pg_bg_cover <?php echo esc_attr($page_header_alignment); ?> <?php if(!empty($title_text)): ?> enabled_custom_title <?php endif; ?>">
      <?php nioland_get_page_header_image(); ?>
          <div class="page_header_content">
            <div class="container">
              <div class="row">
                <div class="col-md-12">
                  <div class="banner_title_inner">
                    <div class="title">
                    <?php the_archive_title('<span class="main_tit">', '</span>'); ?>
                    <?php if(!empty($title_text)): ?>
                        <small class="extra_tit"> <?php echo  do_shortcode(wp_kses($title_text , wp_kses_allowed_html('post'))); ?> </small>
                    <?php endif; ?>
                    </div>
                  </div>
                </div>
              <div class="col-lg-12 nioland">
                  <?php do_action('nioland_custom_breadcrumb'); ?>
              </div>
            </div>
        </div>
        </div>
      </section> 
    <?php endif; ?> 
<?php  }

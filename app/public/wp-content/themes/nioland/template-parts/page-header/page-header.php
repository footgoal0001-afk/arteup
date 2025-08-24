<?php
/*
**============================== 
** nioland Default Page Header
**==============================
*/
add_action('nioland_dafalut_page_header',  'nioland_page_header');
function  nioland_page_header() {   
  if(!nioland_has_page_header()){
    return '';
  }   
  if(is_page_template( 'template-empty.php' ) || is_singular('post')  || is_page_template('template-homepage.php') || is_404() || is_singular('header') || is_singular('sticky_header') || is_singular('footer') || is_singular('mega_menu') || is_post_type_archive('product') || is_tax( 'product_cat')  || is_tax('brand') || is_singular('product')):
    return false;
  endif; 
  $page_header_alignment = get_nioland_option('page_header_alignment');
  $title_text = get_post_meta(get_the_ID() , 'page_header_title', true);
  // blog single 
  $breadcrumb_enable =  get_nioland_option('breadcrumb_enable'); 
  ?>  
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
              <?php if($breadcrumb_enable == true): ?>
                <div class="col-lg-12 nioland">
                  <?php do_action('nioland_custom_breadcrumb'); ?>
                </div>
              <?php endif; ?> 
          </div>
      </div>
      </div>
    </section> 
  
 
<?php  }

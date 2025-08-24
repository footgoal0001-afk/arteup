<?php
/*
**================================================
** nioland Default Page Header Before Core Plugin
**================================================
*/
add_action('nioland_dafalut_page_header_before_core',  'nioland_page_header_before');
function nioland_page_header_before(){
 
  if(is_404() || is_singular('header')  || is_singular('sticky_header') || is_singular('footer') || is_singular('mega_menu') || is_post_type_archive('product') || is_tax( 'product_cat')  || is_tax('brand') || is_singular('product')):
    return false;
  endif;  
  $breadcrumb_enable =  get_nioland_option('breadcrumb_enable');  
?>
  <section class="page_header_default  text-center pg_bg_cover">
    <?php nioland_get_page_header_image(); ?>
        <div class="page_header_content">
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                  <div class="title">
                    <?php the_archive_title(); ?>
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

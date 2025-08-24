<?php
/*
**=================================================== 
** Nioland page header for job page and dashboard
**===================================================
*/
add_action('nioland_get_page_header_for_jobs_single',  'nioland_page_header_for_jobs_single');
function  nioland_page_header_for_jobs_single() {   
  $breadcrumb_enable = get_nioland_option('jobbreadcrumb_enable');   
  $job_listing_single_style = get_nioland_option('job_listing_single_style');  
  $page_header_alignment =  get_nioland_option('page_header_alignment_job_single');  
  if($page_header_alignment == 'text-end' || nioland_get_jon_pageheader_align() == 'text-end'){
    $alignment = 'text-end';
  } elseif($page_header_alignment == 'text-center' || nioland_get_jon_pageheader_align() == 'text-center'){
    $alignment = 'text-center';
  }else{
    $alignment = 'text-start';
  }
  $title_text = get_post_meta(get_the_ID() , 'page_header_title', true);
?> 
    <section class="job_page_titles <?php echo esc_attr($alignment); ?> <?php echo esc_attr($job_listing_single_style); ?><?php if(!empty($title_text)): ?> enabled_custom_title <?php endif; ?>"> 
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
            <div class="col-lg-12 nioland"> 
                <?php job_listing_meta_display(); ?>
            </div>
          </div>
      </div>
    </section>
<?php  }

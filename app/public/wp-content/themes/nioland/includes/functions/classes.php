<?php
/*
** ============================== 
** Nioland Classes Default
** ==============================
*/
add_filter('body_class', 'nioland_body_classes');
function nioland_body_classes($classes){ 
    global $post;
    // Add a class of layout
    $classes[] = nioland_get_layout();
    $classes[] = 'scrollbarcolor';
    // Adds a class of group-blog to blogs with more than 1 published author.
    if (is_multi_author()):
        $classes[] = 'group-blog';
    endif;
    if (is_singular('page')):
        $classes[] = 'page-' . $post->post_name; 
    endif;
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()):
         $classes[] = 'hfeed';
    endif;
    if(is_rtl()):
        $classes[] = 'rtl';
    endif;
    if(is_singular('post')):
        $blog_single_type = get_nioland_option('blog_single_type');
        if($blog_single_type == 'single_stye_two' || nioland_get_post_single() == 'single_stye_two'):
            $classes[] = 'single_niotwo';
        else:
            $classes[] = 'single_nioone';
        endif;
    endif; 
    $product_paginaion_type = get_nioland_option('product_paginaion_type');
    if(is_post_type_archive('product')):
        if($product_paginaion_type == 'infinite' || nioland_get_spagination_option_via_url()  == 'infinite'): 
            $classes[] = 'shop_infinite';
        endif;
    endif;

    $jobs = get_option( 'job_manager_jobs_page_id' );
    $jobs_dash = get_option( 'job_manager_job_dashboard_page_id' );
    $jobs_post = get_option( 'job_manager_submit_job_form_page_id' ); 
    if ( is_page('page-id-'.$jobs.'') ) {
        $classes[] = 'page-jobs';
    }
    if ( is_page('page-id-'.$jobs_dash.'')){
        $classes[] = 'page-job-dashboard';
    }
    if ( is_page('page-id-'.$jobs_post.'')) {
        $classes[] = 'page-post-a-job';
    }
  
    return $classes;
}
 

 
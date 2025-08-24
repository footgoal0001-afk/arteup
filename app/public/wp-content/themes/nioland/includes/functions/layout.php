<?php
/*
** ============================== 
** Nioland Layout
** ==============================
*/
/*
======================================
Display page header
======================================
*/
if(!function_exists('nioland_has_page_header')):
/*
** Check ifcurrent page has page header
** @return bool && get_post_meta(get_the_ID() , 'page_header_enable_disable', true))
*/
function nioland_has_page_header(){
        $page_header_options =  get_nioland_option('page_header_enable');
        if((is_page()  || is_singular(array('post' , 'product'))) && get_post_meta(get_the_ID() , 'page_header_enable_disable', true)):
            return false;
        elseif(is_singular('mega_menu')):
            return false;
        elseif(is_singular('header')):
            return false; 
        elseif(is_singular('sticky_header')):
            return false;
        elseif(is_singular('footer')):
            return false;
        elseif(is_page_template('template-homepage.php')):
            return false;
        elseif(is_page_template('template-blog.php')):
            return false;
        elseif(is_singular('job_listing')):
            return false;  
        elseif(is_attachment()):
            return false;
        endif;
        return $page_header_options;
    }
endif;
/*
======================================
Display page header Image
======================================
*/
if(!function_exists('nioland_get_page_header_image')):
    /**
    * Get page header image URL
    * @return string
    */
    function nioland_get_page_header_image(){    
            if(!nioland_has_page_header()){
                return '';
            }
            if((is_page()  || is_singular(array('post' , 'service' , 'portfolio' , 'product')) || is_post_type_archive('product') || is_tax() || is_tag() || is_day() || is_year() || is_month()  || is_tax( 'product_cat') || is_tax('brand') || is_category())){
                $page_header_bgimages =  get_nioland_option('page_header_bg_image');
                if(get_post_meta(get_the_ID() , 'page_header_bg_image_showss', true) == true){
                    $page_pg_image = get_post_meta(get_the_ID() , 'page_header_bgimage', true);
                    $page_header_bgimages =  $page_pg_image['url'];
                }
            if(!empty($page_header_bgimages['url'])):
            ?>
            <div class="bakground_cover" style="background-image:url(<?php echo esc_url($page_header_bgimages['url']); ?>)"> 
          
            </div>
            <?php
        endif;  
    } 
    else{
        $page_header_blog = get_nioland_option('blog_page_header_bg_image');
        if(!empty($page_header_blog['url'])):
        ?>
        <div class="bakground_cover" style="background-image:url(<?php echo esc_url($page_header_blog['url']); ?>)"> 
        </div>
    <?php endif;   
    }  
}
endif;
/*
======================================
Display Columns
======================================
*/
if(!function_exists('nioland_get_layout')):
/*
**Get Column base on current page
** @return string
*/
function nioland_get_layout(){
    global  $post;  
    $nioland_layout = get_nioland_option('default_layouts' , 'right-sidebar'); 
    $page_layouts =  get_nioland_option('page_layouts' , 'right-sidebar');
    $product_layouts =  get_nioland_option('product_layouts' , 'right-sidebar');
    $product_single_layouts = get_nioland_option('product_single_layouts' , 'right-sidebar');
    $job_layouts =  get_nioland_option('job_layouts' , 'no-sidebar') ;
    if(is_singular() && !is_singular('job_listing') && get_post_meta(get_the_ID() , 'custom_layout', true)):
        $nioland_layout = get_post_meta(get_the_ID() , 'layout', true); 
    elseif(is_singular('job_listing')):
        $nioland_layout = $job_layouts;
    elseif(is_page()):
        $nioland_layout = $page_layouts;
    elseif(is_404()):
        $nioland_layout = 'no-sidebar';
    elseif(is_tax('product_cat') || is_post_type_archive('product')  || is_tax('brand')):
        $nioland_layout =  $product_layouts;
    elseif(is_singular('product')):
        $nioland_layout =  $product_single_layouts;
    elseif(is_singular('mega_menu')):
        $nioland_layout = 'no-sidebar';
    elseif(is_singular('header')):
        $nioland_layout = 'no-sidebar'; 
    elseif(is_singular('footer')):
        $nioland_layout = 'no-sidebar';
    elseif(class_exists('woocommerce')):
        if(is_cart() || is_checkout() || is_account_page()):
            $nioland_layout = 'no-sidebar';
        endif;
    endif; 
return $nioland_layout;
}
endif; 
/*
======================================
Display Columns
======================================
*/
if(!function_exists('nioland_get_content_columns')): 
function nioland_get_content_columns($nioland_layout = null){
    $nioland_layout = $nioland_layout ? $nioland_layout : nioland_get_layout();
    if(class_exists('woocommerce')){
        if(is_cart() || is_checkout() || is_account_page()):
            echo 'no_column';
        endif;
     }
    if('no-sidebar' == $nioland_layout){
        echo 'no_column';
    } else{
        echo 'col-lg-9 col-md-12 col-sm-12 col-xs-12';
     }
   }
endif;
if(!function_exists('nioland_column_for_page')):
    function nioland_column_for_page(){
        if(is_active_sidebar('page-sidebar')):
            nioland_get_content_columns();
        elseif(!is_active_sidebar('page-sidebar')):
            echo esc_html('no_column no_sidebar', 'nioland');
        endif;
    }
endif;
if(!function_exists('nioland_column_for_blog')):
    function nioland_column_for_blog(){
        if(is_active_sidebar('sidebar-blog')):
            nioland_get_content_columns();
        elseif(!is_active_sidebar('sidebar-blog')):
            echo esc_html('no_column', 'nioland');
        endif;
    }
endif;
if (!function_exists('nioland_column_for_shop')):
    function nioland_column_for_shop(){
        if(is_active_sidebar('shop-sidebar')):
            nioland_get_content_columns();
        elseif(!is_active_sidebar('shop-sidebar')):
            echo esc_html('no_column no_sidebar', 'nioland');
        endif;
    }
endif;
if (!function_exists('nioland_column_for_shop_single')):
    function nioland_column_for_shop_single(){
        if(is_active_sidebar('shop-single-sidebar')):
            nioland_get_content_columns();
        elseif(!is_active_sidebar('shop-single-sidebar')):
            echo esc_html('no_column no_sidebar', 'nioland');
        endif;
    }
endif;
if (!function_exists('nioland_column_for_job')):
    function nioland_column_for_job(){
        if(is_active_sidebar('job-sidebar')):
            nioland_get_content_columns();
        elseif(!is_active_sidebar('job-sidebar')):
            echo esc_html('no_column no_sidebar', 'nioland');
        endif;
    }
endif;
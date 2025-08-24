<?php
/*
** ============================== 
** Nioland Funtion File
** ==============================
*/
/*
** ============================== 
**  nioland_common_query
** ============================== 
*/
if(!function_exists('nioland_common_query')):
    function nioland_common_query($post_type){
        $post_list = get_posts(array(
            'post_type' => $post_type,
            'showposts' => -1,
        ));
        $posts = array();
        if (!empty($post_list) && !is_wp_error($post_list)) {
            foreach ($post_list as $post) {
                $options[$post->ID] = $post->post_title;
            }
            return $options;
        }
    }
endif; 
 
/*
=============================================================
Search popup
=============================================================
*/
add_action('nioland_get_search_popup' , 'nioland_search_popup');
function nioland_search_popup() {  
    $category_enable = get_nioland_option('fcategory_enable');
    $search_text = get_nioland_option('search_text');
    ?>
        <div class="search-popup">  
            <div class="close-search zoom-in-zoom-out"><i class="ni-cross1"></i></div>
            <div class="popup-inner">
            <div class="overlay-layer"></div>
                <div class="search-form"> 
                    <form role="search" method="get" action="<?php echo esc_url(home_url( '/' )); ?>">
                        <input type="search" class="search" placeholder="<?php echo esc_attr($search_text); ?>" value="<?php echo get_search_query() ?>" name="s" title="Search" />
                        <button type="submit" class="sch_btn"> <i class="ni-search"></i></button>
                    </form>
                    <?php if($category_enable == true):  
                    $categories = get_categories();
                    if ($categories) {
                        echo '<ul class="post-categories">';
                        foreach ($categories as $category) {
                            echo '<li><a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
                        }
                        echo '</ul>';
                    }
                    endif; ?>
                </div>
            </div>
        </div>
   <?php
  }
 
/*
=========================
nioland back to top
========================
*/
function nioland_back_to_top(){ 
if(get_nioland_option('bactotop_enable') == true){
?> 
    <div class="prgoress_indicator">
      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
      </svg>
    </div>
<?php
}}
add_action('get_nioland_back_to_top', 'nioland_back_to_top');


/*
=========================
nioland preloader
========================
*/
function nioland_preloaders(){ 
    $preloaderimage = get_nioland_option('preloader_image');
    $get_pre_style  = ''; 
    $preloader_get_img  = $preloaderimage['url'];
    if(get_post_meta(get_the_ID() , 'preloader_custom_enable', true)){
        $preloader_get_img = get_post_meta(get_the_ID() , 'preloader_image', true);
        $preloader_get_img = $preloader_get_img ? wp_get_attachment_image_src($preloader_get_img, 'full') : wp_get_attachment_image_url(get_the_ID() , 'full'); 
        $preloader_get_img = $preloader_get_img[0];
    }
    $preloader_mg_get = $preloader_get_img ? 'background-image:url(' . $preloader_get_img . ')!important; ' : '';
    if(!empty($preloader_mg_get)):
        $get_pre_style  = "style=$preloader_mg_get";
    endif;
    ?>
    <div class="loader-wrap">
        <div class="preloader" <?php echo esc_attr($get_pre_style); ?>> 
        </div>
        <div class="layer"> </div>      
        <?php if(empty($preloader_get_img)): ?>
        <div class="animation-preloader"> 
            <div class="spinner"></div>
        </div>
        <?php endif; ?>
    </div>
    <?php  
}
add_action('nioland_get_preloaders', 'nioland_preloaders');

/*
=========================
nioland order Line
========================
*/
function nioland_border_line(){
 ?>
<div class="line_box_outer">
	<div class="lined"></div>
	<div class="lined two"></div>
	<div class="lined three"></div>
	<div class="lined four"></div>
	<div class="lined"></div>
</div>
<?php  
}
add_action('nioland_get_border_line', 'nioland_border_line');
/*
=========================
Nioland Pattern
========================
*/
add_action('nioland_get_patterns', 'nioland_patterns');
function nioland_patterns() { 
    ?>
    <div class="single-pattern-box">
      <div class="pattern-1">
        <svg width="768" height="754" viewBox="0 0 768 754" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M383.203 542.646C374.003 712.646 143.703 754.146 29.7026 753.646C-208.297 707.646 -118.797 395.646 -157.297 331.646C-237.297 177.646 -274.297 43.6463 -68.7974 -216.354C136.703 -476.354 262.203 -253.354 489.203 -246.354C716.203 -239.354 741.703 -57.8537 761.703 0.646332C781.703 59.1463 751.703 200.146 631.703 200.146C346.203 202.646 383.203 487.146 383.203 542.646Z" fill="url(#paint0_linear_743_38919)"/>
        <defs>
        <linearGradient id="paint0_linear_743_38919" x1="-53.5" y1="-6.00196" x2="459.5" y2="423.498" gradientUnits="userSpaceOnUse">
        <stop stop-color="#B6FCFF"/>
        <stop offset="1" stop-color="#C8F8FB" stop-opacity="0"/>
        </linearGradient>
        </defs>
        </svg>
    </div>  
    <div class="pattern-2">
        <svg width="473" height="1156" viewBox="0 0 473 1156" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path opacity="0.6" d="M112.811 783.946C36.6655 937.956 217.662 1087.98 317.679 1143.73C548.751 1220.61 624.949 902.163 690.341 864.869C836.626 768.899 935.374 669.317 884.299 339.404C833.224 9.49005 612.945 143.699 410.815 37.9508C208.685 -67.7976 96.4763 79.2185 49.9994 120.796C3.52252 162.374 -40.0563 301.139 64.9636 360.295C313.585 503.235 140.298 735.147 112.811 783.946Z" fill="url(#paint0_linear_743_38920)"/>
        <defs>
        <linearGradient id="paint0_linear_743_38920" x1="816.676" y1="415.499" x2="-64.2351" y2="518.927" gradientUnits="userSpaceOnUse">
        <stop stop-color="#F9F3BF"/>
        <stop offset="1" stop-color="#FAF2C0" stop-opacity="0"/>
        </linearGradient>
        </defs>
        </svg>
    </div>     
</div>  
<?php
}
  

/*
** ==============================  
**  nioland_the_archive_title
** ============================== 
*/

add_filter('get_the_archive_title', 'nioland_the_archive_title'); 
function nioland_the_archive_title($title){
if(is_search()):
    $title = sprintf(esc_html__('Search Results', 'nioland'));
    elseif(is_404()):
        $title = sprintf(esc_html__('Page Not Found', 'nioland'));
    elseif(is_page()):
        $title = get_the_title();
    elseif(is_single()):
        $title = get_the_title();
    elseif (is_home() && is_front_page()):
        $title = esc_html__('The Latest Posts', 'nioland');
    elseif (is_home() && !is_front_page()):
        $title = get_the_title(get_option('page_for_posts'));
    elseif(is_singular('product')):
        $title = get_the_title(get_the_ID());
    elseif(is_tax() || is_category()  || is_tag()):
        $title = single_term_title('', false);
    elseif(is_singular('post')):
        $title = get_the_title(get_the_ID());
    elseif(function_exists( 'dokan_is_store_page' ) && dokan_is_store_page()):
        $store_user = wcfmmp_get_store( get_query_var( 'author' ) );
        $store_info = $store_user->get_shop_info();
        $title = $store_info['store_name'];
    elseif(function_exists( 'wcfm_is_store_page' ) && wcfm_is_store_page()):
        $store_user   = dokan()->vendor->get( get_query_var( 'author' ) );
        $title = $store_user->get_shop_name();
    elseif(is_post_type_archive('service')):
        $services_page_id = get_option('st_services_page_id');
        if($services_page_id && get_post($services_page_id)):
            $title = get_the_title($services_page_id);
        else:
            $title = esc_html__('Service',  'nioland');
        endif;
    elseif(is_post_type_archive('product')):
        $product_page_id = get_option('st_product_page_id');
        if($product_page_id && get_post($product_page_id)):
            $title = get_the_title($product_page_id);
        else:
            $title = esc_html__('Product',  'nioland');
    endif;
endif;
return $title;
}
/*
** ============================== 
**  Simple Serch
** ============================== 
*/
add_action('nioland_custom_search_setup',  'nioland_simple_search'); 
function nioland_simple_search() { ?>
<form role="search" method="get" action="<?php echo esc_url(home_url( '/' )); ?>">
    <input type="search" class="search" placeholder="<?php echo esc_attr__( 'Search...', 'nioland' ); ?>"
        value="<?php echo get_search_query() ?>" name="s" title="Search" />
    <button type="submit" class="sch_btn"> <i class="ni-search"></i></button>
</form>
<?php 
} 
/*
** ============================== 
**  remove html font
** ============================== 
*/
function nioland_remove_font_classes_from_html($output) {
    $output = preg_replace('/\bclass="(.*?)"/', '', $output);
    return $output;
}

add_filter('language_attributes', 'nioland_remove_font_classes_from_html'); 
/*
** ============================== 
**  remove src set
** ============================== 
*/
function nioland_remove_srcset_and_sizes($content) {
    $content = preg_replace('/(srcset=".*?")/', '', $content);
    $content = preg_replace('/(sizes=".*?")/', '', $content);
    return $content;
}
add_filter('the_content', 'nioland_remove_srcset_and_sizes'); 
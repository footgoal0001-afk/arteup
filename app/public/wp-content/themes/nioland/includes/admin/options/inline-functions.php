<?php
/*
** ============================== 
**   Nioland  Inline Css
** ==============================
*/
add_action('wp_enqueue_scripts', 'nioland_get_css' );
function nioland_get_css() { 
    $css = '';
    /*------=======pre_loader_background======------*/
    $preloader_enables = get_nioland_option('job_listing_style');
    $pre_loader_color_one = get_nioland_option('pre_loader_color_one');
    $pre_loader_color_two = get_nioland_option('pre_loader_color_two');
    $pre_loader_color_three = get_nioland_option('pre_loader_color_three');
    $pre_loader_color_four = get_nioland_option('pre_loader_color_four');
    $pre_loader_color_text = get_nioland_option('pre_loader_color_text');
    $pre_loader_color_text_one = get_nioland_option('pre_loader_color_text_one');
     
        if($preloader_enables  == true):
            if(!empty($pre_loader_color_one)):
                $pre_loader_color_one .= $pre_loader_color_one;
            endif; 
            if(!empty($pre_loader_color_two)):
                $pre_loader_color_two .= $pre_loader_color_two;
            endif; 
            if(!empty($pre_loader_color_three)):
                $pre_loader_color_three .= $pre_loader_color_three;
            endif; 
            if(!empty($pre_loader_color_four)):
                $pre_loader_color_four .= $pre_loader_color_four;
            endif; 
            if(!empty($pre_loader_color_text)):
                $pre_loader_color_text .= $pre_loader_color_text;
            endif; 
            if(!empty($pre_loader_color_text_one)):
                $pre_loader_color_text_one .= $pre_loader_color_text_one;
            endif; 
        endif; 
        // color one
        if(get_post_meta(get_the_ID() , 'metapreloader_enable', true)):
            $pre_loader_color_one = get_post_meta(get_the_ID() , 'metapre_loader_color_one', true);
            $pre_loader_color_two = get_post_meta(get_the_ID() , 'metapre_loader_color_two', true);
            $pre_loader_color_three  = get_post_meta(get_the_ID() , 'metapre_loader_color_three', true);
            $pre_loader_color_four = get_post_meta(get_the_ID() , 'metapre_loader_color_four', true);
            $pre_loader_color_text = get_post_meta(get_the_ID() , 'metapre_loader_color_text', true);
            $pre_loader_color_text_one = get_post_meta(get_the_ID() , 'metapre_loader_color_text_one', true);
        endif;
        if(!empty($pre_loader_color_one)):
            $css .= ':root   {--preloader-background-color:' . $pre_loader_color_one . '!important}';
        endif; 
        // color two 
        if(!empty($pre_loader_color_three)):
            $css .= ':root   {--preloader-spinner-color:' . $pre_loader_color_three . '!important}';
        endif;
        // color three 
        if(!empty($pre_loader_color_two)):
            $css .= ':root   {--preloader-spinner-color-2:' . $pre_loader_color_two . '!important}';
        endif;
        // color four 
        if(!empty($pre_loader_color_three)):
            $css .= ':root   {--preloader-spinner-color-3:' . $pre_loader_color_three . '!important}';
        endif;
        // color text  
        if(!empty($pre_loader_color_text)):
            $css .= ':root   {--preloader-text-color:' . $pre_loader_color_text . '!important}';
        endif;
        if(!empty($pre_loader_color_text_one)):
            $css .= ':root   {--preloader-text-color-1:' . $pre_loader_color_text_one . '!important}';
        endif;
    /*------=======theme color======------*/

            // theme color one
            $theme_color_one = get_nioland_option('theme_color_one');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_color_one = get_post_meta(get_the_ID() , 'metatheme_colo_one', true);
            endif;
            if(!empty($theme_color_one)):
            $css .= ':root   {--color-set-one-1:' . $theme_color_one . '!important}';
            endif;
            // theme color one end
            // theme color Two
            $theme_color_two = get_nioland_option('theme_color_two');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_color_two = get_post_meta(get_the_ID() , 'metatheme_colo_two', true);
            endif;
            if(!empty($theme_color_two)):
                $css .= ':root   {--color-set-one-2:' . $theme_color_two . '!important;  --color-set-one-5:' . $theme_color_two . '!important}';
            endif;
            // theme color Two end
            // theme color Three 
            $theme_color_three = get_nioland_option('theme_color_three');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_color_three = get_post_meta(get_the_ID() , 'metatheme_colo_three', true);
            endif;
            if(!empty($theme_color_three)):
                $css .= ':root   {--color-set-one-3:' . $theme_color_three . '!important}';
            endif;
            // theme color Three end
            // theme color Four
            $theme_color_four = get_nioland_option('theme_color_four');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_color_four = get_post_meta(get_the_ID() , 'metatheme_colo_four', true);
            endif;
            if(!empty($theme_color_four)):
                $css .= ':root   {--color-set-one-4:' . $theme_color_four . '!important}';
            endif;
            // theme color Four end

            // theme background color one
            $theme_bgcolor_one =  get_nioland_option('theme_bgcolor_one');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_bgcolor_one = get_post_meta(get_the_ID() , 'metatheme_bgcolor_one', true);
            endif;
            if(!empty($theme_bgcolor_one)):
                $css .= ':root   {--color-set-one-bg-1:' . $theme_bgcolor_one . '!important}';
            endif;
            // theme background color one end
            // theme background color two
            $theme_bgcolor_two = get_nioland_option('theme_bgcolor_two');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_bgcolor_two = get_post_meta(get_the_ID() , 'metatheme_bgcolor_two', true);
            endif;
            if(!empty($theme_bgcolor_two)):
            $css .= ':root   {--color-set-one-bg-2:' . $theme_bgcolor_two . '!important}';
            endif;
            // theme background color two end
            // theme background color three 
            $theme_bgcolor_three = get_nioland_option('theme_bgcolor_three');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $theme_bgcolor_three = get_post_meta(get_the_ID() , 'metatheme_bgcolor_three', true);
            endif;
            if(!empty($theme_bgcolor_three)):
                $css .= ':root   {--color-set-one-lig-1:' . $theme_bgcolor_three . '!important}';
            endif;
            // theme background color three end

            // theme border color one 
            $border_color = get_nioland_option('border_color');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $border_color = get_post_meta(get_the_ID() , 'metaborder_color', true);
            endif;
            if(!empty($border_color)):
                $css .= ':root   {--color-set-one-bor-1:' . $border_color . '!important}';
            endif;
            // theme border color one end
            // theme border color two
            $border_color_two = get_nioland_option('border_color_two');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $border_color_two = get_post_meta(get_the_ID() , 'metaborder_color_two', true);
            endif;
            if(!empty($border_color_two)):
            $css .= ':root   {--color-set-one-bor-2:' . $border_color_two . '!important}';
            endif;
            // theme border color two end
            // theme border color three
            $border_color_three =  get_nioland_option('border_color_three');
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $border_color_three = get_post_meta(get_the_ID() , 'metaborder_color_three', true);
            endif;
            if(!empty($border_color_three)):
                $css .= ':root   {--color-set-one-bor-3:' . $border_color_three . '!important}';
            endif;
            // theme border color three end


            // theme heading color 
            $heading_color = get_nioland_option('heading_color'); 
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $heading_color = get_post_meta(get_the_ID() , 'metaheading_color', true);
            endif;
            if(!empty($heading_color)):
                $css .= ':root   {--heading-color-one:' . $heading_color . '!important}';
            endif;
            // theme heading color end
            // theme description color 
            $description_color = get_nioland_option('description_color'); 
            if(get_post_meta(get_the_ID() , 'theme_color_enable', true)):
                $description_color = get_post_meta(get_the_ID() , 'metadescription_color', true);
            endif;
            if(!empty($description_color)):
                $css .= ':root   {--content-color-one:' . $description_color . '!important}';
            endif;
            // theme description color end

            // theme mobile menu color 
            $menu_color = get_nioland_option('menu_color');
            if(!empty($menu_color)):
                $css .= ':root   {--mobile-menu-color:' . $menu_color . '!important}';
            endif;
            // theme mobile menu color end
            // theme mobile active menu color 
            $menu_active_color = get_nioland_option('metamenu_active_color');
            if(!empty($menu_active_color)):
                $css .= ':root   {--mobile-menu-active-color:' . $menu_active_color . '!important}';
            endif;
            // theme mobile active color end 
             /*------=======pre_loader_background======------*/
            if(get_post_meta(get_the_ID() , 'body_style_enable', true) == true): 
                $padding_for_body = get_post_meta(get_the_ID() , 'padding_for_body', true);
                if(!empty($padding_for_body)):
                    $css .= 'body {padding:'.$padding_for_body.'!important;}';
                endif;

                $padding_for_body_mb = get_post_meta(get_the_ID() , 'padding_for_body_mb', true);
                if(!empty($padding_for_body_mb)):
                    $css .= '@media(max-width:1024px){ body {padding:'.$padding_for_body_mb.'!important;} }';
                endif;
               
                $body_bg_image = get_post_meta(get_the_ID() , 'body_bg_image', true);
                if(!empty($body_bg_image)):
                    $body_bg_imagecss =  $body_bg_image['url'];
                    $css .= 'body {background-image:url('.$body_bg_imagecss.')!important; background-size:cover; background-repeat:no-repeat;
                    background-position:center; }';
                endif;
                $body_bg_color = get_post_meta(get_the_ID() , 'body_bg_color', true);
                if(!empty($body_bg_color)):
                        $css .= 'body {background:'.$body_bg_color.'!important}';
                 endif;
            endif; 
            // layout 
            // theme mobile active menu color 
            $layout_width_enable = get_nioland_option('layout_width_enable');
            if($layout_width_enable == true): 
                $layout_width_controlss = get_nioland_option('layout_width_control') ;
                if(!empty($layout_width_controlss)):
                    $css .= '@media(min-width:1200px){.container {max-width:' . $layout_width_controlss . '}}';
                endif;
            endif; 
            // theme mobile active color end

            // page header background color
            $pagheadebgcolor = get_nioland_option('pageheader_bg_color');
            if(get_post_meta(get_the_ID() , 'page_header_bgcolor_enable', true)){
                $pagheadebgcolor =   get_post_meta(get_the_ID() , 'page_header_bgcolor', true);
            }
            if(!empty($pagheadebgcolor)):
                $css .= '.page_header_default:before {background:'.$pagheadebgcolor.'!important}';
            endif;
            //  page header background color end

            // page headerpadding color
            $parpadgustom = get_nioland_option('page_header_padding');
            $page_header_padding_custom = get_post_meta(get_the_ID() , 'page_header_padding_custom', true);
            if(!empty($page_header_padding_custom)):
            $parpadgustom =  $page_header_padding_custom;
            endif;
            if(!empty($parpadgustom)):
                 $css .= '.page_header_default {padding:'.$parpadgustom.'!important}';
            endif;
            //  page headerpadding end
            // page header title color 
            $pageheader_title_color = get_nioland_option('pageheader_title_color');
            if(get_post_meta(get_the_ID() , 'page_header_title_enable', true)){
                $pageheader_title_color =   get_post_meta(get_the_ID() , 'page_header_titlecolor', true);
            }
            if(!empty($pageheader_title_color)):
                $css .= ' .page_header_default .page_header_content .title {color:'.$pageheader_title_color.'!important}';
            endif;
            //  page header title color end


             // page header breadcrumb color 
            $pageheader_breadcrumb_color = get_nioland_option('pageheader_breadcrumb_color');
            if(get_post_meta(get_the_ID() , 'page_header_breadcrumb_enable', true)){
                $pageheader_breadcrumb_color =   get_post_meta(get_the_ID() , 'page_header_breadcolor', true);
            }
            if(!empty($pageheader_breadcrumb_color)):
                $css .= ' .breadcrumb li a , .breadcrumb li {color:'.$pageheader_breadcrumb_color.'!important}';
            endif;
            //  page header breadcrumb color end 

            // page header breadcrumb arrow color 
            $pageheader_breadcrumb_arrow_color = get_nioland_option('pageheader_breadcrumb_arrow_color');
            if(get_post_meta(get_the_ID() , 'page_header_breadcrumb_enable', true)){
                $pageheader_breadcrumb_arrow_color =   get_post_meta(get_the_ID() , 'page_header_breadarrcolor', true);
            }
            if(!empty($pageheader_breadcrumb_arrow_color)):
                $css .= ' .breadcrumb li:before {color:'.$pageheader_breadcrumb_arrow_color.'!important}';
            endif;
            //  page header breadcrumb arrow color end
            // search inline style
            $search_br_color = get_nioland_option('search_br_color');
            if(!empty($search_br_color)):
                $css .= ' .search-popup .search-form input[type=search] , .search-popup .post-categories li a {border-color:'.$search_br_color.'!important}';
            endif;

            // image
            $image_size_enable = get_nioland_option('image_size_enable');
            if($image_size_enable == true):
                $pro_image_size = get_nioland_option('pro_image_size');  
                if(!empty($pro_image_size)):
                    $css .= '@media(min-width:768px){body .product-img-zoom img , .product-img-action-wrap  img , .product_style_five .product-img-inner a img ,
                        .product_grid_style_two .woocommerce-product-gallery__wrapper img {height:'.$pro_image_size.'!important; width:auto!important; margin-left:auto!important; margin-right:auto!important;}}';
                endif;
                $mdpro_image_size = get_nioland_option('mdpro_image_size');  
                if(!empty($mdpro_image_size)):
                    $css .= '@media(max-width:768px){body .product-img-zoom img ,  .product-img-action-wrap img , .product_style_five .product-img-inner a img ,
                        .product_grid_style_two .woocommerce-product-gallery__wrapper img {height:'.$mdpro_image_size.'!important; width:auto!important; margin-left:auto!important; margin-right:auto!important;}}';
                endif;
            endif;
            //  title
            $product_title_resize = get_nioland_option('product_title_resize');  
            if($product_title_resize == true):
                $text_over_flow_size = get_nioland_option('text_over_flow_size');  
                if(!empty($text_over_flow_size)):
                    $css .= '.product_card-one .content-wrap .title_20{ 
                        text-overflow: ellipsis;
                        white-space: initial;
                        display: -webkit-box;
                        -webkit-line-clamp: '.$text_over_flow_size.'!important;
                        -webkit-box-orient: vertical; overflow:hidden;}';
                endif;
                $title_height = get_nioland_option('title_height');  
                if(!empty($title_height)):
                    $css .= '.product_card-one .content-wrap .title_20{ height: '.$title_height.'!important; }';
                endif;
            endif;
     

    wp_add_inline_style('nioland-main-style', $css);
}


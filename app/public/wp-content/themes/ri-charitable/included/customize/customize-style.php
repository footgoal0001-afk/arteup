<?php
//////////////////////////////////////////////////////////////////
// Customizer - Add CSS
//////////////////////////////////////////////////////////////////
function rit_customizer_css() { ?>
    <style type="text/css">

        <?php
            $font_family = (get_theme_mod('rit_body_font_select', 'google') == 'google') ? get_theme_mod('rit_body_font_google', 'Montserrat') : get_theme_mod('rit_body_font_standard', 'Arial');
            $rit_custom_primary_color = get_theme_mod('rit_accent_color', '#32ae8b');
            $rit_nav_link_hover_color = get_theme_mod('rit_nav_link_hover_color', '#32ae8b');
            $rit_nav_sub_bg_color = get_theme_mod('rit_nav_sub_bg_color', '#ffffff');
            $rit_body_link_hover_color = get_theme_mod('rit_body_link_hover_color', '#32ae8b');
            $rit_copyright_link_hover_color = get_theme_mod('rit_copyright_link_hover_color', '#32ae8b');
            $rit_footer_center_link_hover = get_theme_mod('rit_footer_center_link_hover', '#32ae8b');
            if(get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != ''){
                $rit_custom_primary_color = $rit_nav_sub_bg_color = $rit_body_link_hover_color = $rit_nav_link_hover_color = $rit_copyright_link_hover_color = $rit_footer_center_link_hover = $rit_copyright_link_hover_color = get_post_meta(get_the_ID(), 'rit_custom_primary_color', true);
            }
        ?>
        <?php
            $font_body = $font_menu = $font_heading = '';

            $google_body_default = array('family' => 'Hind', 'variants' => array('300','400','500','700'), 'subsets' => array('latin'));
            $google_menu_default = array('family' => 'Dosis', 'variants' => array('300','400','500','700'), 'subsets' => array('latin'));
            $google_heading_default = array('family' => 'Dosis', 'variants' => array('300','400','500','700'), 'subsets' => array('latin'));

            $google_body = json_decode(get_theme_mod('rit_body_font_google', json_encode($google_body_default)), true);
            $google_menu = json_decode(get_theme_mod('rit_menu_font_google', json_encode($google_menu_default)), true);
            $google_heading = json_decode(get_theme_mod('rit_heading_font_google', json_encode($google_heading_default)), true);
            if(get_theme_mod('rit_body_font_select', 'google') == 'standard'){
                $font_body = get_theme_mod('rit_body_font_standard', 'Arial');
            } else {
                if(isset($google_body['family'])){
                    $font_body = $google_body['family'];
                }
            }
            if(get_theme_mod('rit_menu_font_select', 'google') == 'standard'){
                $font_menu = get_theme_mod('rit_menu_font_standard', 'Arial');
            } else {
                if(isset($google_menu['family'])){
                    $font_menu = $google_menu['family'];
                }
            }
            if(get_theme_mod('rit_heading_font_select', 'google') == 'standard'){
                $font_heading = get_theme_mod('rit_heading_font_standard', 'Arial');
            } else {
                if(isset($google_heading['family'])){
                    $font_heading = $google_heading['family'];
                }
            }
        ?>

        body,
        input.newsletter-submit[type="submit"],
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item li.mega-menu-item > a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link{
            font-family: "<?php echo esc_attr($font_body); ?>";
        }

        #main-navigation{
            font-family: "<?php echo esc_attr($font_menu); ?>";
        }

        .rit-heading,
        .site-footer .newsletter-submit,
        .feat-text .feat-title,
        .rit-element-title,
        .rit-tab-title,
        .style-3 .image-hover-inner .content h4,
        .selectBox-dropdown-menu.orderby-selectBox-dropdown-menu li a,
        .product-label,
        .price,
        a.button,
        .button,
        .quantity #qty,
        .rit-product-details,
        .header-action .rit-drop-wrap,
        .search-wrap input[type="text"],
        .rit-text-button .rit-text,
        .tparrows.special span:before,
        .slicknav_nav a,
        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6,
        .rit-portfolio-masonry #rit-masonry-filter li,
        .rit-pagination a,
        .entry-action a,
        .testimonial-item .name,
        .rit-element-course .chart-content,
        .course-raise,
        .rit-course-boxed .course-percent-progress span,
        .link{
            font-family: "<?php echo esc_attr($font_heading); ?>";
        }

        h1 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h1', '36')) . 'px' ?>;
        }

        h2 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h2', '30')) . 'px' ?>;
        }

        h3 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h3', '24')) . 'px' ?>;
        }

        h4 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h4', '22')) . 'px' ?>;
        }

        h5 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h5', '20')) . 'px' ?>;
        }

        h6 {
            font-size: <?php echo esc_attr(get_theme_mod('rit_font_size_h6', '18')) . 'px' ?>;
        }

        <?php // ---------  Accent Color ------------ // ?>
        .accent, .accent-color,
        .content-grid .entry-title a:hover,
        .rit-full-layout .info-cat a,
        .icon-thumbnail i,
        .rit-button-white,
        .header-white #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link:hover,
        .is-sticky .header-light #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link:hover,
        .header-light .header-action-2 .rit-button,
        .slider-boxed .feat-cat a,
        .article-meta .post-cat a,
        .article-meta .author-link,
        .article-meta .post-comment a:hover,
        .single-content .entry-content a,
        .tweet-list li a,
        .tweet-list li span,
        .rit-news-inner .readmore a:hover,
        .rit-button-light-accent,
        .rit-element-course .chart-content,
        .raise,
        #mega-menu-wrap-primary #mega-menu-primary .rit-element-course .rit-recent-item h5 a:hover,
        #mega-menu-wrap-primary #mega-menu-primary div.see-more a:hover,
        .menu-mobile .rit-recent-item a:hover,
        .woocommerce .woocommerce-message::before,
        .woocommerce .woocommerce-info::before,
        .rit-icon-box-inner:hover .icon i{
            color: <?php echo esc_attr($rit_custom_primary_color); ?>;
        }
        <?php
            $hex_accent = ri_charitable_hex2rgba($rit_custom_primary_color);
        ?>
        .se-pre-con .loader::before{
            border-color: <?php echo esc_attr($rit_custom_primary_color); ?> rgba(<?php echo esc_attr($hex_accent[0]); ?>, <?php echo esc_attr($hex_accent[1]); ?>, <?php echo esc_attr($hex_accent[2]); ?>, 0.2) rgba(<?php echo esc_attr($hex_accent[0]); ?>, <?php echo esc_attr($hex_accent[1]); ?>, <?php echo esc_attr($hex_accent[2]); ?>, 0.2);
        }
        .rit-full-layout .info-cat a,
        .rit-button-light-accent,
        .entry-action a:hover,
        .single-content .entry-content a,
        .tparrows.rit-navigation:hover,
        .rit-news-inner .readmore a:hover,
        .comment-form input[type="text"]:focus,
        .comment-form input[type="email"]:focus,
        .comment-form input[type="url"]:focus,
        .comment-form textarea:focus,
        .woocommerce .woocommerce-message,
        .woocommerce .woocommerce-info,
        .woocommerce form .form-row.woocommerce-validated .select2-container,
        .woocommerce form .form-row.woocommerce-validated input.input-text,
        .woocommerce form .form-row.woocommerce-validated select,
        .rit-icon-box-item .icon{
            border-color: <?php echo esc_attr($rit_custom_primary_color); ?> !important;
        }
        .rit-icon-box-item .icon:before{
            border-color: transparent transparent <?php echo esc_attr($rit_custom_primary_color); ?> transparent;
        }
        .rit-course-boxed .course-percent-progress span:before{
            border-color: <?php echo esc_attr($rit_custom_primary_color); ?> transparent transparent transparent;
        }
        .rit-button-light-accent:hover,
        .product-label.label-sale,
        .rit-button-accent,
        .site-footer .newsletter-submit,
        .layout-vertical .rit-icon-box-item .icon,
        .contact-section i,
        .post-related h5:after,
        .comments h5:after,
        .comment-respond h3:after,
        button,
        input[type="button"],
        input[type="reset"],
        input[type="submit"],
        .tparrows.rit-navigation:hover,
        .rit-navigation .tp-bullet,
        .vc_tta.vc_general .rit-accordion.vc_active .vc_tta-panel-title > a,
        .rit-icon-box-item .icon,
        .owl-theme .owl-controls .owl-page span,
        .style-boxed .rit-icon-box-item .icon,
        .widget-title:after,
        .rit-pagination .current,
        .rit-pagination li:hover,
        blockquote:before,
        .comment-meta-actions a:hover,
        .rit-course-boxed .course-percent-progress,
        .rit-course-boxed .course-percent-progress span,
        .rit-course-boxed .course-percent-progress:after,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link::after,
        .pagination span.current, .pagination a:hover,
        .woocommerce .widget_price_filter .ui-slider .ui-slider-range,
        .woocommerce .widget_price_filter .ui-slider .ui-slider-handle,
        .woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button,
        .woocommerce span.onsale,
        .woocommerce nav.woocommerce-pagination ul li a:focus,
        .woocommerce nav.woocommerce-pagination ul li a:hover,
        .woocommerce nav.woocommerce-pagination ul li span.current,
        .woocommerce div.product .woocommerce-tabs ul.tabs li.active{
            background-color: <?php echo esc_attr($rit_custom_primary_color); ?>
        }
        .bg-accent{
            background-color: <?php echo esc_attr($rit_custom_primary_color); ?> !important;
        }
        .slider-boxed .feat-overlay .feat-cat{ border-bottom: 1px solid <?php echo esc_attr($rit_custom_primary_color); ?>; }
        a,
        .article-meta .post-cat a:hover,
        .article-meta .author-link:hover,
        .post-author h5 a:hover{ color: <?php echo esc_attr(get_theme_mod('rit_body_link_color', '#666666')); ?>; }
        a:hover{ color: <?php echo esc_attr($rit_body_link_hover_color); ?>; }
        h1{ color: <?php echo esc_attr(get_theme_mod('rit_body_h1_color', '#363636')); ?>; }
        h2, h2 a{ color: <?php echo esc_attr(get_theme_mod('rit_body_h2_color', '#363636')); ?>; }
        h3{ color: <?php echo esc_attr(get_theme_mod('rit_body_h3_color', '#363636')); ?>; }
        h4{ color: <?php echo esc_attr(get_theme_mod('rit_body_h4_color', '#363636')); ?>; }
        h5{ color: <?php echo esc_attr(get_theme_mod('rit_body_h5_color', '#363636')); ?>; }
        h6{ color: <?php echo esc_attr(get_theme_mod('rit_body_h6_color', '#363636')); ?>; }

        <?php // ---------  Body ------------ // ?>
        body, .entry-content p, .entry-content li{
            color: <?php echo esc_attr(get_theme_mod('rit_body_text_color', '#666666')); ?>;
        }
        body{
            font-size: <?php echo esc_attr(get_theme_mod('rit_enable_body_font_size', '14')); ?>px;
            line-height: <?php echo esc_attr(get_theme_mod('rit_enable_bodyline_height', '20')); ?>px;
            background-color: <?php echo esc_attr(get_theme_mod('rit_body_bg_color', '#ffffff')); ?>;
            <?php if(get_theme_mod('rit_body_bg_image', '')){ ?>
                background-image: url(<?php echo esc_url(get_theme_mod('rit_body_bg_image', '')); ?>);
                background-repeat: <?php echo esc_attr(get_theme_mod('rit_body_bg_repeat', 'repeat')); ?>;
                background-size: <?php echo esc_attr(get_theme_mod('rit_body_bg_size', 'auto')); ?>;
                background-attachment: <?php echo esc_attr(get_theme_mod('rit_body_bg_attachment', 'scroll')); ?>;
            <?php } ?>
        }
        #content{
            background-color: <?php echo esc_attr(get_theme_mod('rit_page_background_color', 'transparent')); ?>;
        <?php if(get_theme_mod('rit_page_bg', '')){ ?>
            background-image: url(<?php echo esc_url(get_theme_mod('rit_page_bg', '')); ?>);
            background-repeat: <?php echo esc_attr(get_theme_mod('rit_page_bg_repeat', 'repeat')); ?>;
            background-size: <?php echo esc_attr(get_theme_mod('rit_page_bg_size', 'auto')); ?>;
            background-attachment: <?php echo esc_attr(get_theme_mod('rit_page_bg_attachment', 'scroll')); ?>;
        <?php } ?>
        }
        .layout-vertical .rit-icon-box-item .icon{
            border-color: <?php echo esc_attr(get_theme_mod('rit_body_bg_color', '#ffffff')); ?>;;
        }

        <?php // ---------  Header Top ------------ // ?>
        <?php
            $rit_custom_bg_header_top = get_theme_mod('rit_header_top_bg', '#f9f9f9');
            $rit_custom_color_header = get_theme_mod('rit_header_top_text', '#666666');
            $rit_custom_header_top_link_color = get_theme_mod('rit_header_top_link', '#666666');
            $rit_custom_header_top_border = get_post_meta(get_the_ID(), 'rit_custom_header_top_border', true);
            $rit_header_top_border_opacity = get_post_meta(get_the_ID(), 'rit_header_top_border_opacity', true);
            if(get_post_meta(get_the_ID(), 'rit_custom_bg_header_top', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_bg_header_top', true) != ''){
                $rit_custom_bg_header_top = get_post_meta(get_the_ID(), 'rit_custom_bg_header_top', true);
            } elseif(get_post_meta(get_the_ID(), 'rit_custom_bg_header_top', true) == 'tran'){
                $rit_custom_bg_header_top = 'transparent';
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_color_header', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_color_header', true) != ''){
                $rit_custom_color_header = get_post_meta(get_the_ID(), 'rit_custom_color_header', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_header_top_link_color', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_header_top_link_color', true) != ''){
                $rit_custom_header_top_link_color = get_post_meta(get_the_ID(), 'rit_custom_header_top_link_color', true);
            }
        ?>
        #header-top{
            background-color: <?php echo esc_attr($rit_custom_bg_header_top); ?>;
            color: <?php echo esc_attr($rit_custom_color_header); ?>;
        }
        <?php if(isset($rit_custom_header_top_border) && $rit_custom_header_top_border != '#' && $rit_custom_header_top_border != ''){
        $header_top_border = ri_charitable_hex2rgba($rit_custom_header_top_border);
        ?>
        #header-top{
            border-bottom: 1px solid rgba(<?php echo esc_attr($header_top_border[0]); ?>, <?php echo esc_attr($header_top_border[1]); ?>, <?php echo esc_attr($header_top_border[2]); ?>, <?php echo esc_attr($rit_header_top_border_opacity); ?>);
        }
        @media only screen and (max-width: 767px) {
            #header-top{
                border-bottom: 1px solid rgba(<?php echo esc_attr($header_top_border[0]); ?>, <?php echo esc_attr($header_top_border[1]); ?>, <?php echo esc_attr($header_top_border[2]); ?>, 0.1);
            }
        }
        #header-top .search-mini{
            border-color: rgba(<?php echo esc_attr($header_top_border[0]); ?>, <?php echo esc_attr($header_top_border[1]); ?>, <?php echo esc_attr($header_top_border[2]); ?>, <?php echo esc_attr($rit_header_top_border_opacity); ?>);
        }
        <?php } ?>
        .rit-search .search-field{
            color: <?php echo esc_attr($rit_custom_color_header); ?>;
        }
        #header-top .rit-search .search-field,
        #header-top .rit-search .search-field:-ms-input-placeholder,
        #header-top .rit-search .search-field::-webkit-input-placeholder,
        #header-top .rit-search .search-field::-moz-placeholder{
            color: <?php echo esc_attr($rit_custom_color_header); ?>;
        }
        #header-top a{
            color: <?php echo esc_attr($rit_custom_header_top_link_color); ?>;
        }
        #header-top a:hover{
            color: <?php echo esc_attr(get_theme_mod('rit_header_top_link_hover', '#32ae8b')); ?>;
        }

        <?php // ---------  Header ------------ // ?>
        <?php
            $rit_header_height = get_theme_mod('rit_header_height', '87');
            if(get_post_meta(get_the_ID(), 'rit_header_height', true) != ''){
                $rit_header_height = get_post_meta(get_the_ID(), 'rit_header_height', true);
            }
        ?>
        .header-inner{
            min-height: <?php echo esc_attr($rit_header_height) . 'px'; ?>;
            height: <?php echo esc_attr($rit_header_height) . 'px'; ?>;
        }
        .site-header{
            color: <?php echo esc_attr(get_theme_mod('rit_header_text_color', '#353535')); ?>;
        }
        <?php
            $rit_custom_bg_header_sticky = $rit_bg_header_mobile = $rit_bg_header_search = '';
            $rit_custom_bg_header = get_theme_mod('rit_header_background_color', '#ffffff');
            if(get_post_meta(get_the_ID(), 'rit_custom_bg_header', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_bg_header', true) != ''){
                $rit_custom_bg_header = get_post_meta(get_the_ID(), 'rit_custom_bg_header', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_bg_header', true) == 'tran'){
                $rit_custom_bg_header = 'transparent';
                $rit_custom_bg_header_sticky = '#ffffff';
                $rit_bg_header_mobile = '#353535';
            }
        ?>
        .site-header, #sticker{
            background-color: <?php echo esc_attr($rit_custom_bg_header); ?>;
        }
        <?php if($rit_bg_header_mobile != ''){ ?>
        @media only screen and (max-width: 767px) {
            .site-header, #sticker{
                background-color: <?php echo esc_attr($rit_bg_header_mobile); ?>;
            }
            .slicknav_btn .slicknav_icon-bar {
                background-color: #fff;
            }
        }
        <?php } ?>
        <?php if($rit_custom_bg_header_sticky != '') { ?>
        .is-sticky #sticker{
            background-color: <?php echo esc_attr($rit_custom_bg_header_sticky); ?>;
        }
        .is-sticky #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link{
            color: #333;
        }
        <?php } ?>
        .site-header a, .menu-wrap i, .menu-toggle i{ color: <?php echo esc_attr(get_theme_mod('rit_header_link_color', '#ffffff')); ?>; }
        .site-header a:hover{ color: <?php echo esc_attr(get_theme_mod('rit_header_link_hover_color', '#353535')); ?>; }
        .site-header .header-action{
            padding-top: <?php echo esc_attr(($rit_header_height - 40) / 2) . 'px'; ?>;
        }
        #main-navigation #menu-main-menu > li > a, #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link, #main-navigation .menu > ul > li > a{ line-height: <?php echo esc_attr($rit_header_height) . 'px'; ?> }
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link, #main-navigation .menu > ul > li > a{ height: <?php echo esc_attr($rit_header_height) . 'px'; ?> }

        <?php // ---------  Main Navigation ------------ // ?>
        #main-navigation{
            background-color: <?php echo esc_attr(get_theme_mod('rit_nav_bg_color', 'transparent')); ?>;
            color: <?php echo esc_attr(get_theme_mod('rit_nav_text_color', '#333333')); ?>;
        }
        <?php
            $rit_custom_color_link_header = get_theme_mod('rit_nav_link_color', '#333333');
            if(get_post_meta(get_the_ID(), 'rit_custom_color_link_header', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_color_link_header', true) != ''){
                $rit_custom_color_link_header = get_post_meta(get_the_ID(), 'rit_custom_color_link_header', true);
            }
        ?>
        #main-navigation li a{
            font-size: <?php echo esc_attr(get_theme_mod('rit_enable_menu_font_size', '14')); ?>px;
            color: <?php echo esc_attr($rit_custom_color_link_header); ?>
        }
        <?php if(get_post_meta(get_the_ID(), 'rit_custom_color_link_header', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_color_link_header', true) != ''){ ?>
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link{
            color: <?php echo esc_attr($rit_custom_color_link_header); ?>;
        }
        .slicknav_btn .slicknav_icon-bar{
            background-color: <?php echo esc_attr($rit_custom_color_link_header); ?>;
        }
        <?php } ?>
        <?php if(get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_primary_color', true) != ''){ ?>
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item.mega-current-menu-item > a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item.mega-current-menu-ancestor > a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item.mega-toggle-on > a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-item > a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item > a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item > a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item li.mega-menu-item > a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item li.mega-menu-item > a.mega-menu-link:focus{
            color: <?php echo esc_attr($rit_custom_primary_color); ?>
        }
        #mega-menu-wrap-primary #mega-menu-primary > li.mega-menu-flyout ul.mega-sub-menu{
            border-color: <?php echo esc_attr($rit_custom_primary_color); ?>;
        }
        <?php } ?>
        #main-navigation li a:hover, #main-navigation li.current-menu-item a{
            color: <?php echo esc_attr($rit_nav_link_hover_color); ?>
        }
        #main-navigation .sub-menu,
        #main-navigation .children{
            background-color: <?php echo esc_attr($rit_nav_sub_bg_color); ?>;
        }
        #main-navigation .sub-menu li a,
        #main-navigation .children li a{
            color: <?php echo esc_attr(get_theme_mod('rit_nav_sub_link_color', '#333333')); ?>
        }
        #main-navigation .sub-menu li a:hover,
        #main-navigation .children li a:hover{
            color: <?php echo esc_attr(get_theme_mod('rit_nav_sub_link_hover_color', '#32ae8b')); ?>
        }

        <?php // ---------  Logo ------------ // ?>
        <?php
            $rit_logo_top_spacing = get_theme_mod('rit_logo_top_spacing', '32');
            if(get_post_meta(get_the_ID(), 'rit_logo_top_spacing', true) != '#' && get_post_meta(get_the_ID(), 'rit_logo_top_spacing', true) != ''){
                $rit_logo_top_spacing = get_post_meta(get_the_ID(), 'rit_logo_top_spacing', true);
            }
        ?>
        #logo, #logo-retina{
            padding-top: <?php echo esc_attr($rit_logo_top_spacing); ?>px;
            padding-bottom: <?php echo esc_attr(get_theme_mod('rit_logo_bottom_spacing', '0')); ?>px;
        }
        .slicknav_btn{
            margin-top: <?php echo esc_attr($rit_logo_top_spacing + 4); ?>px;;
        }


        <?php // ---------  Color - Breadcrumb  ------------ // ?>
        .breadcrumbs,
        .woocommerce-breadcrumb{
            background-color: <?php echo esc_attr(get_theme_mod('rit_breadcrumb_bg_color', '#f7f8fa')); ?>;
            color: <?php echo esc_attr(get_theme_mod('rit_breadcrumb_color', '#252525')); ?>;
        }
        .breadcrumbs a,
        .woocommerce .woocommerce-breadcrumb,
        .woocommerce .woocommerce-breadcrumb a{
            color: <?php echo esc_attr(get_theme_mod('rit_breadcrumb_link_color', '#252525')); ?>;
        }
        .breadcrumbs a:hover,
        .woocommerce-breadcrumb a:hover{
            color: <?php echo esc_attr(get_theme_mod('rit_breadcrumb_link_hover_color', '#32ae8b')); ?>;
        }
        .breadcrumbs .separator,
        .woocommerce-breadcrumb i{
            color: <?php echo esc_attr(get_theme_mod('rit_breadcrumb_separator_color', '#999999')); ?>;
        }

        <?php // ---------  Footer ------------ // ?>
        #footer-top{
            background-color: <?php echo esc_attr(get_theme_mod('rit_footer_top_bg', '#202020')); ?>;
        }
        #footer-top,
        #footer-top .widget-title{
            color: <?php echo esc_attr(get_theme_mod('rit_footer_top_color', '#ffffff')); ?>;
        }
        #footer-top a{
            color: <?php echo esc_attr(get_theme_mod('rit_footer_top_link', '#666666')); ?>;
        }
        #footer-top a:hover{
            color: <?php echo esc_attr(get_theme_mod('rit_footer_top_link_hover', '#32ae8b')); ?>;
        }
        <?php
            $rit_custom_bg_footer = get_theme_mod('rit_footer_center_bg', '#202020');
            $rit_custom_footer_text = get_theme_mod('rit_footer_center_color', '#ffffff');
            $rit_custom_footer_link = get_theme_mod('rit_footer_center_link', '#666666');
            if(get_post_meta(get_the_ID(), 'rit_custom_bg_footer', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_bg_footer', true) != ''){
                $rit_custom_bg_footer = get_post_meta(get_the_ID(), 'rit_custom_bg_footer', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_footer_text', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_footer_text', true) != ''){
                $rit_custom_footer_text = get_post_meta(get_the_ID(), 'rit_custom_footer_text', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_footer_link', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_footer_link', true) != ''){
                $rit_custom_footer_link = get_post_meta(get_the_ID(), 'rit_custom_footer_link', true);
            }
        ?>
        #footer-center{
            background-color: <?php echo esc_attr($rit_custom_bg_footer); ?>;
        }
        #footer-center .widget-title,
        .site-footer .newsletter-email,
        #footer-center{
            color: <?php echo esc_attr($rit_custom_footer_text); ?>;
        }
        #footer-center a{
            color: <?php echo esc_attr($rit_custom_footer_link); ?>;
        }
        #footer-center a:hover{
            color: <?php echo esc_attr($rit_footer_center_link_hover); ?>;
        }

        <?php // ---------  Coppy Right ------------ // ?>
        <?php
            $rit_custom_bg_copyright = get_theme_mod('rit_copyright_bg_color', '#202020');
            $rit_custom_copyright_text = get_theme_mod('rit_copyright_text_color', '#5c5c5c');
            $rit_custom_copyright_link = get_theme_mod('rit_copyright_link_color', '#5c5c5c');
            if(get_post_meta(get_the_ID(), 'rit_custom_bg_copyright', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_bg_copyright', true) != ''){
                $rit_custom_bg_copyright = get_post_meta(get_the_ID(), 'rit_custom_bg_copyright', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_copyright_text', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_copyright_text', true) != ''){
                $rit_custom_copyright_text = get_post_meta(get_the_ID(), 'rit_custom_copyright_text', true);
            }
            if(get_post_meta(get_the_ID(), 'rit_custom_copyright_link', true) != '#' && get_post_meta(get_the_ID(), 'rit_custom_copyright_link', true) != ''){
                $rit_custom_copyright_link = get_post_meta(get_the_ID(), 'rit_custom_copyright_link', true);
            }
        ?>
        #coppy-right{
            background-color: <?php echo esc_attr($rit_custom_bg_copyright); ?>;
            color: <?php echo esc_attr($rit_custom_copyright_text); ?>;
        }
        #coppy-right a{ color: <?php echo esc_attr($rit_custom_copyright_link); ?>; }
        .site-footer .rit-social ul li a{ border-color: <?php echo esc_attr($rit_custom_copyright_link); ?>; }
        #coppy-right a:hover, #coppy-right p i{ color: <?php echo esc_attr($rit_copyright_link_hover_color); ?>; }
        .site-footer .rit-social ul li a:hover{
            border-color: <?php echo esc_attr($rit_copyright_link_hover_color); ?>;
        }

        <?php // ---------  Custom Style ------------ // ?>
        <?php if(get_theme_mod( 'rit_custom_css' )) : ?>
        <?php echo get_theme_mod( 'rit_custom_css' ); ?>
        <?php endif; ?>

    </style>
<?php
}

add_action( 'wp_head', 'rit_customizer_css' );

?>
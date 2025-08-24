<?php
/*
======================
 Page Header Settings
======================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Page Header Settings', 'nioland' ),
            'id'     => 'page_header_settings_option',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-website',
            'fields' => array( 
                array(
                    'id'       => 'page_header_enable',
                    'type'     => 'switch', 
                    'title'    => __('Page Header Enable / Disable', 'nioland'),
                    'default'  => true,
                ), 
                
                array(
                    'id'    => 'page_header_alignment',
                    'type'  => 'select',
                    'title' => esc_html__( 'Page Header Alignment' , 'nioland' ),
                    'options'  => array(
                        'text-start' => esc_html__( 'Text Start', 'nioland' ),
                        'text-center' => esc_html__( 'Text Center', 'nioland' ),
                        'text-end' => esc_html__( 'Text End ', 'nioland' ), 
                    ),
                    'default'  => 'text-start',
                ),
               
                array(
                    'id'       => 'breadcrumb_enable',
                    'type'     => 'switch', 
                    'title'    => __('Breadcrumb Enable / Disable', 'nioland'),
                    'default'  => true,
                    'required' => array( 'page_header_enable', '=', true ),
                ),
    
                array(
                    'id'       => 'page_header_bg_image',
                    'type'     => 'media', 
                    'url'      => true,
                    'title'    => __('Page header Background Image', 'nioland'),
                
                ),
                array(
                    'id'       => 'blog_page_header_bg_image',
                    'type'     => 'media', 
                    'url'      => true,
                    'title'    => __('Blog Page header Background Image', 'nioland'),
                
                ), 
                array(
                    'id'       => 'pageheader_bg_color',
                    'type'     => 'color',
                    'title'    => __('Page Header Background Color', 'nioland'), 
                    'validate' => 'color',
                
                ),
                array(
                    'id'       => 'page_header_padding',
                    'type'     => 'text',
                    'title'    => __('Page Header Padding', 'nioland'),
                    'placeholder'    => __('5rem 0px 5rem 0px', 'nioland'),
                    'default'  => '',
            
                ), 
                array(
                    'id'       => 'pageheader_title_color',
                    'type'     => 'color',
                    'title'    => __('Page Header Title COlor', 'nioland'), 
                    'validate' => 'color',
                
                ),
                array(
                    'id'       => 'pageheader_breadcrumb_color',
                    'type'     => 'color',
                    'title'    => __('Page Header Breadcrumb Color', 'nioland'), 
                    'validate' => 'color',
                
                ), 
                array(
                    'id'       => 'pageheader_breadcrumb_arrow_color',
                    'type'     => 'color',
                    'title'    => __('Page Header Breadcrumb Arrow Color', 'nioland'), 
                    'validate' => 'color',
            
                ), 
            )
        )
);


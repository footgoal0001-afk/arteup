<?php
/*
=================================
Mobile Header Settings
==================================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Option Panel Color Settings', 'nioland' ),
        'id'     => 'option_panel_color_settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'subsection' => true, // Enable subsection
        'icon'   => 'el el-brush',
        'fields' => array(
            array(         
                'id'       => 'opbg',
                'type'     => 'background',
                'title'    => __('Option Panel Background', 'nioland'), 
                'output'    => array('.option_panel-popup .option_boxed'),
            ),   
            array(
                'id'       => 'op_overlay_bg',
                'type'     => 'color',
                'title'    => __('Option Panel Overlay Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' =>'.option_panel-popup .sdmenu_overlay'),
            ),
            array(
                'id'       => 'opcolorone',
                'type'     => 'color',
                'title'    => __('Option Panel Title Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>'.option_panel-popup .title_no_a_28 , .option_panel-popup .post_contet_modal .modal_post_grid .title_no_a_18 '),
            ),
            array(
                'id'       => 'opcolortwo',
                'type'     => 'color',
                'title'    => __('Option Panel Text Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>'.option_panel-popup .option_boxed .about_company , .option_panel-popup label , .option_panel-popup .contact_panel a , 
                .option_panel-popup .coyrite'),
            ),
            array(
                'id'       => 'opcolorthree',
                'type'     => 'color',
                'title'    => __('Option Panel Contact form Input , textarea colors', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>' .option_panel-popup input[type=search], .option_panel-popup input[type=text], .option_panel-popup input[type=email], .option_panel-popup input[type=url], .option_panel-popup input[type=password], .option_panel-popup input[type=tel], .option_panel-popup .wp-block-search__input, .option_panel-popup select, .option_panel-popup textarea '),
            ),
            array(         
                'id'       => 'opcolorfour',
                'type'     => 'background',
                'background-repeat' => false,
                'background-attachment' => false,
                'background-position' => false,
                'background-image' => false,
                'background-clip' => false,
                'background-origin' => false,
                'background-size' => false,
                'preview_media' => false,
                'title'    => __('Option Panel Input , textarea   Background', 'nioland'), 
                'output'    => array(' .option_panel-popup input[type=search], .option_panel-popup input[type=text], .option_panel-popup input[type=email], .option_panel-popup input[type=url], .option_panel-popup input[type=password], .option_panel-popup input[type=tel], .option_panel-popup .wp-block-search__input, .option_panel-popup select, .option_panel-popup textarea '),
            ),   
            array(
                'id'       => 'opcolorinputeight',
                'type'     => 'color',
                'title'    => __('Option Panel Input , textarea  Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' =>' .option_panel-popup input[type=search], .option_panel-popup input[type=text], .option_panel-popup input[type=email], .option_panel-popup input[type=url], .option_panel-popup input[type=password], .option_panel-popup input[type=tel], .option_panel-popup .wp-block-search__input, .option_panel-popup select, .option_panel-popup textarea '),
            ),
            array(
                'id'       => 'opcolorfive',
                'type'     => 'color',
                'title'    => __('Option Panel Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' =>' .option_panel-popup .post_contet_modal , .option_panel-popup .option_boxed .log_bx , .option_panel-popup .contact_panel , .option_panel-popup .post_contet_modal .modal_post_grid ,
                .option_panel-popup .owl-carousel .owl-nav .owl-prev, .option_panel-popup .owl-carousel .owl-nav .owl-next' ,
                'background' =>'.option_panel-popup .owl-carousel .owl-nav .owl-prev, .option_panel-popup .owl-carousel .owl-nav .owl-next '),
            ),
            array(
                'id'       => 'opcolorsix',
                'type'     => 'color',
                'title'    => __('Option Panel Icon Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>' .option_panel-popup .contact_panel a i  '),
            ),
            array(
                'id'       => 'opcolorsixss',
                'type'     => 'color',
                'title'    => __('Option Panel Button Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>'.option_panel-popup .wpcf7-submit '),
            ),
            array(
                'id'       => 'opcolorseven',
                'type'     => 'color',
                'title'    => __('Option Panel button Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' =>' .option_panel-popup .wpcf7-submit '),
            ),
            array(
                'id'       => 'opcoloreight',
                'type'     => 'color',
                'title'    => __('Option Panel button Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' =>' .option_panel-popup .wpcf7-submit '),
            ),
            
        )
    )
);


 
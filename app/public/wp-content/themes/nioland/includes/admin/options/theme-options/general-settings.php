<?php
/*
====================
General Settings
====================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'General Settings', 'nioland' ),
            'id'     => 'general_settings',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-wrench',
            'fields' => array(
                array(
                    'id' => 'maintanace_mode',
                    'type' => 'section',
                    'title' => __('Maintenance Mode Section', 'nioland'),
                    'indent' => true ,
                ), 
                array(
                    'id'       => 'enable_maintenance',
                    'type'     => 'switch',
                    'title'    => esc_html__( 'Maintenance Mode Enable / Disable ', 'nioland' ),
                    'default'  => false,
                ), 
                array(
                    'id'       => 'maintenance_image',
                    'type'     => 'media', 
                    'url'      => true,
                    'title'    => __('Maintenance Image', 'nioland'),
                    'required' => [ 'enable_maintenance', '=', true ],
                ),
                array(
                    'id'       => 'maintenance_title',
                    'type'     => 'text', 
                    'default'  =>  __('Site Under Maintenance.', 'nioland'),
                    'title'    => __('Maintenance Title', 'nioland'),
                    'required' => [ 'enable_maintenance', '=', true ],
                ),
                array(
                    'id'       => 'maintenance_description',
                    'type'     => 'textarea', 
                    'default'  =>  __('This website is currently undergoing maintenance.', 'nioland'),
                    'title'    => __('Maintenance Description', 'nioland'),
                    'required' => [ 'enable_maintenance', '=', true ],
                ),
                array(
                    'id' => 'cookies_sec',
                    'type' => 'section',
                    'title' => __('Cookies Section', 'nioland'),
                    'indent' => true ,
                ), 
                array(
                    'id'       => 'enable_cookies',
                    'type'     => 'switch',
                    'title'    => esc_html__( 'Cookies Mode Enable / Disable ', 'nioland' ),
                    'default'  => false,
                ), 
                array(
                    'id'       => 'cookies_description',
                    'type'     => 'textarea', 
                    'default'  =>  __('This website uses cookies to ensure you get the best experience on our website.', 'nioland'),
                    'title'    => __('Cookies Description', 'nioland'),
                    'required' => [ 'enable_cookies', '=', true ],
                ),
                array(
                    'id'       => 'cookies_button_one',
                    'type'     => 'text', 
                    'default'  =>  __('Accept', 'nioland'),
                    'title'    => __('Button One', 'nioland'),
                    'required' => [ 'enable_cookies', '=', true ],
                ),
                
                array(
                    'id' => 'linesec',
                    'type' => 'section',
                    'title' => __('Line Section', 'nioland'),
                    'indent' => true ,
                ), 
                array(
                    'id'       => 'border_enable',
                    'type'     => 'switch',
                    'title'    => esc_html__( 'Border Line Enable', 'nioland' ),
                    'default'  => false,
                ),
                array(
                    'id'       => 'border_line',
                    'type'     => 'background',
                    'background-repeat' => false,
                    'background-attachment' => false,
                    'background-position' => false,
                    'background-image' => false,
                    'background-clip' => false,
                    'background-origin' => false,
                    'background-size' => false,
                    'preview_media' => false,
                    'output'      => array('.line_box_outer .lined'),
                    'title'    => __('Line Color', 'nioland'), 
                    'required' => [ 'border_enable', '=', true ],
                ),
 
                //preloader back ti top
                array(
                    'id' => 'preloadersect',
                    'type' => 'section',
                    'title' => __('Preloader Section', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'preloader_enables',
                    'type'     => 'switch', 
                    'title'    => __('Preloader Enable  / Disable', 'nioland'),
                    'subtitle' => __('Preloader', 'nioland'),
                    'default'  => false,
                ),  
                
                 array(
                    'id'       => 'preloader_image',
                    'type'     => 'media', 
                    'url'      => true,
                    'default'  => array(
                        'url'=> '', 
                    ),
                    'title'    => __('Preloader Image', 'nioland'),
                    'required' => [ 'preloader_enables', '=', true ],
                ),
             
                array(         
                    'id'       => 'pre_loader_color_one',
                    'type'     => 'color',
                    'title'    => __('Preloader Color One', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ),

                array(         
                    'id'       => 'pre_loader_color_two',
                    'type'     => 'color',
                    'title'    => __('Preloader Color Two', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ),

                array(         
                    'id'       => 'pre_loader_color_three',
                    'type'     => 'color',
                    'title'    => __('Preloader Color Three', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ), 
                array(         
                    'id'       => 'pre_loader_color_four',
                    'type'     => 'color',
                    'title'    => __('Preloader Color Four', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ), 
                array(         
                    'id'       => 'pre_loader_color_text',
                    'type'     => 'color',
                    'title'    => __('Preloader Close Background Color', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ), 
                array(         
                    'id'       => 'pre_loader_color_text_one',
                    'type'     => 'color',
                    'title'    => __('Preloader Close Icon Color', 'nioland'),
                    'validate' => 'color',
                    'required' => [ 'preloader_enables', '=', true ],
                ), 
                array(
                    'id'       => 'bactotop_enable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Back to top Enable /Disable', 'nioland'),
                ), 
                array(
                    'id' => 'breasect',
                    'type' => 'section',
                    'title' => __('Breadcrumb Section', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'bdhomes',
                    'type'     => 'text', 
                    'default'  =>  __('Home', 'nioland'),
                    'title'    => __('Breadcrumb Home Text', 'nioland'),
                ),


                //Backto top
                array(
                    'id' => 'jssection',
                    'type' => 'section',
                    'title' => __('Enable / Disable Back to top Section', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'bactotop_enable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Back to Top Enable /  Disable', 'nioland'),
                ),
                   // Notice
                   array(
                    'id' => 'adminsection',
                    'type' => 'section',
                    'title' => __('Admin Notice Section', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'adminnotice',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Admin Notice Enable /  Disable', 'nioland'),
                ),
            ),
        ));
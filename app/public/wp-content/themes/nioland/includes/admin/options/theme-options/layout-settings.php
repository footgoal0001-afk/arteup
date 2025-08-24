<?php
/*
====================
Layout Settings
====================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Layout Settings', 'nioland' ),
            'id'     => 'layout_settings_all',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-list',
            'fields' => array(
                array(
                    'id'       => 'default_layouts',
                    'type'     => 'image_select',
                    'title'    => esc_html__( 'Default Layouts', 'nioland' ),
                    'subtitle' => esc_html__( 'Choose your layouts Styles', 'nioland' ),
                    'options'  => array(
        
                        'no-sidebar'  => array(
                            'alt' => esc_html__( 'Full Width', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/full-width.png',
                        ),
                        'right-sidebar'  => array(
                            'alt' => esc_html__( 'Right Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/right-sidebar.png',
                        ),
                        'left-sidebar'  => array(
                            'alt' => esc_html__( 'Left Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/left-sidebar.png',
                        ),
                    ),
                    'default' => 'right-sidebar',
                ),
                array(
                    'id'       => 'page_layouts',
                    'type'     => 'image_select',
                    'title'    => esc_html__( 'Page Layouts', 'nioland' ),
                    'subtitle' => esc_html__( 'Choose your layouts Styles', 'nioland' ),
                    'options'  => array(
                        'no-sidebar'  => array(
                            'alt' => esc_html__( 'Full Width', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/full-width.png',
                        ),
                        'right-sidebar'  => array(
                            'alt' => esc_html__( 'Right Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/right-sidebar.png',
                        ),
                        'left-sidebar'  => array(
                            'alt' => esc_html__( 'Left Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/left-sidebar.png',
                        ),
                    ),
                    'default' => 'right-sidebar',
                ),
                array(
                    'id'       => 'product_layouts',
                    'type'     => 'image_select',
                    'title'    => esc_html__( 'Product Layouts', 'nioland' ),
                    'subtitle' => esc_html__( 'Choose your layouts Styles', 'nioland' ),
                    'options'  => array(
        
                        'no-sidebar'  => array(
                            'alt' => esc_html__( 'Full Width', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/full-width.png',
                        ),
                        'right-sidebar'  => array(
                            'alt' => esc_html__( 'Right Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/right-sidebar.png',
                        ),
                        'left-sidebar'  => array(
                            'alt' => esc_html__( 'Left Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/left-sidebar.png',
                        ),
                       
                    ),
                    'default' => 'no-sidebar',
                ), 
                array(
                    'id'       => 'product_single_layouts',
                    'type'     => 'image_select',
                    'title'    => esc_html__( 'Product Single Layouts', 'nioland' ),
                    'subtitle' => esc_html__( 'Choose your layouts Styles', 'nioland' ),
                    'options'  => array(
        
                        'no-sidebar'  => array(
                            'alt' => esc_html__( 'Full Width', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/full-width.png',
                        ),
                        'right-sidebar'  => array(
                            'alt' => esc_html__( 'Right Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/right-sidebar.png',
                        ),
                        'left-sidebar'  => array(
                            'alt' => esc_html__( 'Left Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/left-sidebar.png',
                        ),
                    ),
                    'default' => 'no-sidebar',
                ), 
                array(
                    'id'       => 'job_layouts',
                    'type'     => 'image_select',
                    'title'    => esc_html__( 'Job Layouts', 'nioland' ),
                    'subtitle' => esc_html__( 'Choose your layouts Styles', 'nioland' ),
                    'options'  => array( 
                        'no-sidebar'  => array(
                            'alt' => esc_html__( 'Full Width', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/full-width.png',
                        ),
                        'right-sidebar'  => array(
                            'alt' => esc_html__( 'Right Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/right-sidebar.png',
                        ),
                        'left-sidebar'  => array(
                            'alt' => esc_html__( 'Left Sidebar', 'nioland' ),
                            'img' => get_template_directory_uri() . '/assets/images/left-sidebar.png',
                        ),
                    ),
                    'default' => 'no-sidebar',
                ), 
                array(
                    'id'       => 'layout_width_enable',
                    'type'     => 'switch', 
                    'title'    => __('Layout Width Enable / Disable', 'nioland'),
                    'default'  => true,
                ),
                array(
                    'id'       => 'layout_width_control',
                    'type'     => 'text', 
                    'default'  =>  '1350px',
                    'desc'  => esc_html__( 'This is for deafult  container width for reduce and increase width. Use Like this eg(1500px , 1170px)', 'nioland' ),
                    'title'    => __('Layout Width', 'nioland'),
                    'required' => array( 'layout_width_enable', '=', true ),
                ),
        )
 ));


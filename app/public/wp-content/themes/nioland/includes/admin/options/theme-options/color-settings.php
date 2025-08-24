<?php
/*
====================
Theme Color Settings
====================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Color Settings', 'nioland' ),
            'id'     => 'color_scheme',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-brush',
            'fields' => array(
                array(
                    'id' => 'blog_page_section',
                    'type' => 'section',
                    'title' => __('Theme Color Settings', 'nioland'),
                    'indent' => true ,
                ),
                    array(
                        'id' => 'theme_color_section',
                        'type' => 'section',
                        'title' => __('Theme Primary Colors', 'nioland'),
                        'indent' => true ,
                    ),
                
                    array(
                        'id'       => 'theme_color_one',
                        'type'     => 'color',
                        'title'    => __('Theme Color (1)', 'nioland'), 
                        'validate' => 'color',
                    ),
                    array(
                        'id'       => 'theme_color_two',
                        'type'     => 'color',
                        'title'    => __('Theme Color (2)', 'nioland'), 
                        'validate' => 'color',
                    ),
                
                    array(
                        'id'       => 'theme_color_three',
                        'type'     => 'color',
                        'title'    => __('Theme Color (3)', 'nioland'), 
                        'validate' => 'color',
                    ),
                
                    array(
                        'id'       => 'theme_color_four',
                        'type'     => 'color',
                        'title'    => __('Theme Color (4)', 'nioland'), 
                        'validate' => 'color',
                    ),
                

                    array(
                        'id' => 'theme_bgcolor_section',
                        'type' => 'section',
                        'title' => __('Theme Background Colors', 'nioland'),
                        'indent' => true ,
                    ),
                
                    array(
                        'id'       => 'theme_bgcolor_one',
                        'type'     => 'color',
                        'title'    => __('Theme Background Color (1)', 'nioland'), 
                        'validate' => 'color',
                    ),
                    array(
                        'id'       => 'theme_bgcolor_two',
                        'type'     => 'color',
                        'title'    => __('Theme Background Color (2)', 'nioland'), 
                        'description'    => __('Use Light Color', 'nioland'), 
                        'validate' => 'color',
                    ),
                    array(
                        'id'       => 'theme_bgcolor_three',
                        'type'     => 'color',
                        'title'    => __('Theme Background Color (3) ', 'nioland'), 
                        'description'    => __('Use Light Color', 'nioland'), 
                        'validate' => 'color',
                    ),
                

                    array(
                        'id' => 'theme_heding_clor_section',
                        'type' => 'section',
                        'title' => __('Theme Heading Colors', 'nioland'),
                        'indent' => true ,
                    ),
                    array(
                        'id'       => 'heading_color',
                        'type'     => 'color',
                        'title'    => __('Heading Color', 'nioland'), 
                        'validate' => 'color',
                    ),
                
                    array(
                        'id'       => 'description_color',
                        'type'     => 'color',
                        'title'    => __('Text  Color', 'nioland'), 
                        'validate' => 'color',
                    ),
                    array(
                        'id' => 'theme_border_color_sect',
                        'type' => 'section',
                        'title' => __('Border Colors', 'nioland'),
                        'indent' => true ,
                    ),

                    array(
                        'id'       => 'border_color',
                        'type'     => 'color',
                        'title'    => __('Border Color', 'nioland'), 
                        'validate' => 'color',
                    ),

                    array(
                        'id'       => 'border_color_two',
                        'type'     => 'color',
                        'title'    => __('Border Color (2)', 'nioland'), 
                        'validate' => 'color',
                    ),

                    array(
                        'id'       => 'border_color_three',
                        'type'     => 'color',
                        'title'    => __('Border Color (3)', 'nioland'), 
                        'validate' => 'color',
                    ),
        
                    array(
                        'id' => 'theme_mobile_color_sect',
                        'type' => 'section',
                        'title' => __('Mobile Menu Colors', 'nioland'),
                        'indent' => true ,
                    ),

                    array(
                        'id'       => 'menu_color',
                        'type'     => 'color',
                        'title'    => __('Mobile Menu Color', 'nioland'), 
                        'validate' => 'color',
                    ),
                
                    array(
                        'id'       => 'menu_active_color',
                    'type'     => 'color',
                    'title'    => __('Mobile Menu Active Color', 'nioland'), 
                    'validate' => 'color',
                    ),
            
        )
    )   
);


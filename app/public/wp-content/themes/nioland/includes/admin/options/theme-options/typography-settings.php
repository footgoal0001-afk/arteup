<?php
/*
====================
Typography Settings
====================
*/
Redux::setSection( $opt_name, array(

    'title'         => esc_html__( 'Typography Settings', 'nioland' ),
    'id'         => 'typography_setting',
    'desc'          => '',
    'icon'          => 'el el-font',
    'fields' => array(  
        array(
            'id' => 'font_family_enable',
            'type' => 'switch',
            'title' => esc_html__('Default Font Family Enable', 'nioland'),
            'desc' => esc_html__('Enable to fontfamily to change font family', 'nioland'),
        ),
        array(
            'id' => 'font_familt_common',
            'type' => 'typography',
            'title' => esc_html__('Font Family Primary', 'nioland'),
            'google' => true,
            'color' => false,
            'font-backup' => true,
            'font-family' => true,
            'subsets' => true,
            'font-size' => false,
            'font-weight' => false,
            'font-style' => false,
            'line-height' => false,
            'text-align' => false,
            'units' => 'px',
            'default' => array(
             'font-family' => '', 
             ),
            
             'required' => array('font_family_enable', '=', true),
        ),
    
        array(
            'id' => 'font_familt_common_two',
            'type' => 'typography',
            'title' => esc_html__('Font Family Secondary', 'nioland'),
            'google' => true,
            'color' => false,
            'font-backup' => true,
            'font-family' => true,
            'subsets' => true,
            'text-align' => false,
            'font-size' => false,
            'font-style' => false,
            'font-weight' => false,
            'line-height' => false,
            'units' => 'px',
            'default' => array(
             'font-family' => '', 
             ),
            'required' => array('font_family_enable', '=', true),
        ),
        
        array(
        'id' => 'heading_style_h1_enable_desk',
        'type' => 'switch',
        'title' => esc_html__('Enable H1 Custom Font (Desktop)', 'nioland'),
        'desc' => esc_html__('Enable to customize the theme heading h1 tag font (Desktop)', 'nioland'),
        ),

        array(

            'id' => 'h1_typography',
            'type' => 'typography',
            'title' => esc_html__('H1 Font Typography (Desktop)', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true,
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h1 heading font for the theme (Desktop)', 'nioland'),
            'default' => array(
            'font-style' => '',
            'google' => true,
            'font-size' => ' ',
            'line-height' => ''
            ),
            'required' => array('heading_style_h1_enable_desk', '=', true),
        ),

        array(
         'id' => 'heading_style_h1_enable_mob',
         'type' => 'switch',
         'title' => esc_html__('Enable H1 Custom Font (Mobile)', 'nioland'),
         'desc' => esc_html__('Enable to customize the theme heading h1 tag font (Mobile)', 'nioland'),
        ),
    
        array(
         'id' => 'h1_typography_mobile',
         'type' => 'typography',
         'title' => esc_html__('H1 Font Typography (Mobile)', 'nioland'),
         'font-family' => false,
         'text-align' => false,
         'color' => false,
         'font-style' => false,
         'google' => false,
         'font-weight' => false,
         'subsets' => true,
         'font-backup' => false,
      
         'units' => 'px',
         'subtitle' => esc_html__('Apply options to customize the h1 heading font for the theme (Mobile)', 'nioland'),
         'default' => array(
             'font-style' => '',
             'font-size' => ' ',
             'line-height' => ''
             ),
             'required' => array('heading_style_h1_enable_mob', '=', true),
        ),

        // h2 custom fonts
        array(
            'id' => 'heading_style_h2_enable_desk',
            'type' => 'switch',
            'title' => esc_html__('Enable H2 Custom Font (Desktop)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h2 tag font (Desktop)', 'nioland'),
        ),

        array(
            'id' => 'h2_typography',
            'type' => 'typography',
            'title' => esc_html__('H2 Font Typography (Desktop)', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true,
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h2 heading font for the theme (Desktop)', 'nioland'),
                'default' => array(
                'color' => '',
                'font-style' => '',
                'google' => true,
                'font-size' => '',
                'line-height' => ''
            ),
            'required' => array('heading_style_h2_enable_desk', '=', true),
        ),

        array(
         'id' => 'heading_style_h2_enable_mob',
         'type' => 'switch',
         'title' => esc_html__('Enable H2 Custom Font (Mobile)', 'nioland'),
         'desc' => esc_html__('Enable to customize the theme heading h2 tag font (Mobile)', 'nioland'),
        ),

         array(
             'id' => 'h2_typography_mobile',
             'type' => 'typography',
             'title' => esc_html__('H2 Font Typography (Mobile)', 'nioland'),
             'font-family' => false,
             'text-align' => false,
             'color' => false,
             'google' => false,
             'font-weight' => false,
             'font-style' => false,
             'subsets' => true,
             'font-backup' => false,
             'units' => 'px',
             'subtitle' => esc_html__('Apply options to customize the h2 heading font for the theme (Mobile)', 'nioland'),
             'default' => array(
                 'font-style' => '',
                 'font-size' => ' ',
                 'line-height' => ''
            ),
            'required' => array('heading_style_h2_enable_mob', '=', true),
        ),
         // h3 custom fonts
        array(
            'id' => 'heading_style_h3_enable_desk',
            'type' => 'switch',
            'title' => esc_html__('Enable H3 Custom Font (Desktop)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h3 tag font (Desktop)', 'nioland'),
        ), 
        array(
            'id' => 'h3_typography',
            'type' => 'typography',
            'title' => esc_html__('H3 Font Typography (Desktop)', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true, 
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h3 heading  for the theme (Desktop)', 'nioland'),
            'default' => array(
            'font-style' => '',
            'google' => true,
            'font-size' => '',
            'line-height' => ''
            ),
            'required' => array('heading_style_h3_enable_desk', '=', true),
        ),

        array(
         'id' => 'heading_style_h3_enable_mob',
         'type' => 'switch',
         'title' => esc_html__('Enable H3 Custom Font (Mobile)', 'nioland'),
         'desc' => esc_html__('Enable to customize the theme heading h3 tag font (Mobile)', 'nioland'),
        ),
    
         array(
             'id' => 'h3_typography_mobile',
             'type' => 'typography',
             'title' => esc_html__('H3 Font Typography (Mobile)', 'nioland'),
             'font-family' => false,
             'text-align' => false,
             'font-weight' => false,
             'font-style' => false,
             'color' => false,
             'google' => false,
             'subsets' => true,
             'font-backup' => false,
       
             'units' => 'px',
             'subtitle' => esc_html__('Apply options to customize the h3 heading font for the theme (Mobile)', 'nioland'),
             'default' => array(
                 'font-style' => '',
                 'font-size' => ' ',
                 'line-height' => ''
            ),
            'required' => array('heading_style_h3_enable_mob', '=', true),
        ),

          // h4 custom fonts
        array(
            'id' => 'heading_style_h4_enable_desk',
            'type' => 'switch',
            'title' => esc_html__('Enable H4 Custom Font (Desktop)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h4 tag font', 'nioland'),
        ),
        array(
            'id' => 'h4_typography',
            'type' => 'typography',
            'title' => esc_html__('H4 Font Typography', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true,
 
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h4 heading font for the theme', 'nioland'),
            'default' => array(
            'font-style' => '',
            
            'google' => true,
            'font-size' => '',
            'line-height' => ''
            ),
            'required' => array('heading_style_h4_enable_desk', '=', true),
        ),
        array(
            'id' => 'heading_style_h4_enable_mob',
            'type' => 'switch',
            'title' => esc_html__('Enable H4 Custom Font (Mobile)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h4 tag font (Mobile)', 'nioland'),
        ),

        array(
            'id' => 'h4_typography_mobile',
            'type' => 'typography',
            'title' => esc_html__('H4 Font Typography (Mobile)', 'nioland'),
            'font-family' => false,
            'text-align' => false,
            'color' => false,
            'google' => false,
            'font-weight' => false,
            'font-style' => false,
            'subsets' => true,
            'font-backup' => false,
    
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h4 heading font for the theme (Mobile)', 'nioland'),
            'default' => array(
            'font-style' => '',
            'font-size' => ' ',
            'line-height' => ''
            ),
            'required' => array('heading_style_h4_enable_mob', '=', true),
        ),
        // h5 custom fonts
        array(
            'id' => 'heading_style_h5_enable_desk',
            'type' => 'switch',
            'title' => esc_html__('Enable H5 Custom Font (Desktop)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h5 tag font', 'nioland'),
        ),
        array(
            'id' => 'h5_typography',
            'type' => 'typography',
            'title' => esc_html__('H5 Font Typography', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true,
        
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h5 heading font for the theme', 'nioland'),
            'default' => array(
            'font-style' => '',
            'google' => true,
            'font-size' => '',
            'line-height' => ''
            ),
            'required' => array('heading_style_h5_enable_desk', '=', true),
        ),
        array(
         'id' => 'heading_style_h5_enable_mob',
         'type' => 'switch',
         'title' => esc_html__('Enable H5 Custom Font (Mobile)', 'nioland'),
         'desc' => esc_html__('Enable to customize the theme heading h5 tag font (Mobile)', 'nioland'),
        ),
    
        array(
         'id' => 'h5_typography_mobile',
         'type' => 'typography',
         'title' => esc_html__('H5 Font Typography (Mobile)', 'nioland'),
         'font-family' => false,
         'text-align' => false,
         'color' => false,
         'google' => false,
         'font-weight' => false,
         'font-style' => false,
         'subsets' => true,
         'font-backup' => false,
     
         'units' => 'px',
         'subtitle' => esc_html__('Apply options to customize the h5 heading font for the theme (Mobile)', 'nioland'),
         'default' => array(
             'font-style' => '',
             'font-size' => ' ',
             'line-height' => ''
             ),
             'required' => array('heading_style_h5_enable_mob', '=', true),
        ),

         // h6 csutom fonts

        array(
            'id' => 'heading_style_h6_enable_desk',
            'type' => 'switch',
            'title' => esc_html__('Enable H6 Custom Font (Desktop)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h6 tag font', 'nioland'),
        ),

        array(
            'id' => 'h6_typography',
            'type' => 'typography',
            'title' => esc_html__('H6 Font Typography', 'nioland'),
            'google' => false,
            'color' => false,
            'font-backup' => false,
            'font-family' => false,
            'subsets' => true,
 
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h6 heading font for the theme', 'nioland'),
            'default' => array(
            'font-style' => '',
            'google' => true,
            'font-size' => '',
            'line-height' => ''
            ),
            'required' => array('heading_style_h6_enable_desk', '=', true),
        ),

        array(
            'id' => 'heading_style_h6_enable_mob',
            'type' => 'switch',
            'title' => esc_html__('Enable H6 Custom Font (Mobile)', 'nioland'),
            'desc' => esc_html__('Enable to customize the theme heading h6 tag font (Mobile)', 'nioland'),
        ),
    
        array(
            'id' => 'h6_typography_mobile',
            'type' => 'typography',
            'title' => esc_html__('H6 Font Typography (Mobile)', 'nioland'),
            'font-family' => false,
            'text-align' => false,
            'color' => false,
            'google' => false,
            'font-weight' => false,
            'font-style' => false,
            'subsets' => true,
            'font-backup' => false,
   
            'units' => 'px',
            'subtitle' => esc_html__('Apply options to customize the h6 heading font for the theme (Mobile)', 'nioland'),
            'default' => array(
                'font-style' => '',
                'font-size' => ' ',
                'line-height' => ''
                ),
                'required' => array('heading_style_h6_enable_mob', '=', true),
        ),
        array(
         'id' => 'body_custom_fonts',
         'type' => 'switch',
         'title' => esc_html__('Use Body,Paragraph Custom Font', 'nioland'),
         'desc' => esc_html__('Enable to customize the theme body,p tag font', 'nioland'),
        ),
        array(
         'id' => 'body_typography',
         'type' => 'typography',
         'title' => esc_html__('Body Font Typography', 'nioland'),
         'google' => false,
         'color' => false,
         'font-backup' => false,
         'font-family' => false,
         'subsets' => true,
      
         'units' => 'px',
         'subtitle' => esc_html__('Apply options to customize the body,paragraph font for the theme', 'nioland'),
         'default' => array(
       
             'font-style' => '',
             
             'google' => true,
             'font-size' => '',
             'line-height' => ''
         ),
         'required' => array('body_custom_fonts', '=', true),
        ),

    ),
));

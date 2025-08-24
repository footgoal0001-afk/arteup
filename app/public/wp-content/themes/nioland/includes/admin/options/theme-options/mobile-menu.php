<?php
/*
=================================
Mobile Header Settings
==================================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Mobile Menu Settings', 'nioland' ),
            'id'     => 'mobile_header_settings',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-iphone-home',
            'fields' => array(
                array(
                    'id'       => 'panel_search_enable',
                    'type'     => 'switch', 
                    'title'    => __('Search  Enable', 'nioland'),
                    'default'  => false,
                ),  
                array(
                    'id'       => 'contact_enable',
                    'type'     => 'switch', 
                    'title'    => __('Contact  Enable', 'nioland'),
                    'default'  => false,
                ), 
                array(
                    'id'       => 'mobile_phone_number',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Phone Number', 'nioland' ),
                    'required' => array( 'mobile_phone_enable', '=', true ),
                    'default' => esc_html__('9806071234', 'nioland') ,
                    'required' => array( 'contact_enable', '=', true ),
                ),
    
              
                array(
                    'id'       => 'mobile_mail_number',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Mail Id', 'nioland' ),
                    'required' => array( 'mobile_email_enable', '=', true ),
                    'default' => esc_html__('sendmail@example.com', 'nioland') ,
                    'required' => array( 'contact_enable', '=', true ),
                ),
    
               
                array(
                    'id'       => 'mobile_button_enable',
                    'type'     => 'switch', 
                    'title'    => __('Button Enable', 'nioland'),
                    'default'  => false,
                ),
                array(
                    'id'       => 'mobile_button_text',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Button Text One', 'nioland' ),
                    'required' => array( 'mobile_button_enable', '=', true ),
                    'default' => esc_html__('Contact', 'nioland') ,
                ),
                array(
                    'id'       => 'mobile_button_link',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Button Link One', 'nioland' ),
                    'placeholder' => esc_html__('https://example.com', 'nioland') ,
                    'required' => array( 'mobile_button_enable', '=', true ),
                ),   
                array(
                    'id'       => 'mobile_button_text_two',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Button Text Two', 'nioland' ),
                    'required' => array( 'mobile_button_enable', '=', true ),
                    'default' => esc_html__('Service', 'nioland') ,
                ),
                array(
                    'id'       => 'mobile_button_link_two',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Button Link Two', 'nioland' ),
                    'placeholder' => esc_html__('https://example.com', 'nioland') ,
                    'required' => array( 'mobile_button_enable', '=', true ),
                ),    
                array(
                    'id'       => 'mobile_social_media_enable',
                    'type'     => 'switch', 
                    'title'    => __('Share Enable (Social Media)', 'nioland'),
                    'default'  => false,
                ), 
                array(
                    'id'          => 'social_media_text',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Text One', 'nioland' ),
                    'placeholder' => __( 'fa fa-facebook', 'nioland' ),
                    'default' => __( 'fa fa-facebook', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
                array(
                    'id'          => 'social_media_link',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Link One', 'nioland' ),
                    'placeholder' => __( '#', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
            
                array(
                    'id'          => 'social_media_text_two',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Text Two', 'nioland' ),
                    'placeholder' => __( 'fa fa-twitter', 'nioland' ),
                    'default' => __( 'fa fa-twitter', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
                array(
                    'id'          => 'social_media_link_two',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Link Two', 'nioland' ),
                    'placeholder' => __( '#', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
               
                array(
                    'id'          => 'social_media_text_three',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Text Three', 'nioland' ),
                    'placeholder' => __( 'fa fa-skype', 'nioland' ),
                    'default' => __( 'fa fa-skype', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
                array(
                    'id'          => 'social_media_link_three',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Link Three', 'nioland' ),
                    'placeholder' => __( '#', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
              
                array(
                    'id'          => 'social_media_text_four',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Text Four', 'nioland' ),
                    'placeholder' => __( 'fa fa-youtube', 'nioland' ),
                    'default' => __( 'fa fa-youtube', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
                array(
                    'id'          => 'social_media_link_four',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Link Four', 'nioland' ),
                    'placeholder' => __( '#', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
              
                array(
                    'id'          => 'social_media_text_five',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Text Five', 'nioland' ),
                    'placeholder' => __( 'fa fa-instagram', 'nioland' ),
                    'default' => __( 'fa fa-instagram', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ),
                array(
                    'id'          => 'social_media_link_five',
                    'type'        => 'text',
                    'title'    => esc_html__( 'Social Media Icon Link Five', 'nioland' ),
                    'placeholder' => __( '#', 'nioland' ),
                    'required' => array( 'mobile_social_media_enable', '=', true ),
                ), 
    )
));


 
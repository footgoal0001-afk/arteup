<?php
/*
=======================
 Woocommerce Settings
=======================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Woocommerce Deals Settings', 'nioland' ),
        'id'     => 'woocommerce_deals_settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'icon'   => 'el el-shopping-cart-sign',
        'subsection' => true ,
        'fields' => array( 
            array(
                'id' => 'woocommerce_dealsection',
                'type' => 'section',
                'title' => __('Woocommerce Deals Settings', 'nioland'),
                'indent' => true 
            ),  
            array(
                'id' => 'enable_woocommerce_deals',
                'type' => 'switch',
                'title' => __('Enable Woocommerce Deals', 'nioland'),
                'default' => true 
            ),  
            array(
                'id'       => 'deals_banner_enable_disable',
                'type'     => 'switch', 
                'title'    => __('Deals Banner Above Shop Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
                'required' => array('enable_woocommerce_deals', '=', true),
            ), 
            array(
                'id'       => 'dbanner_image',
                'type'     => 'media', 
                'url'      => true,  
                'title'    => __('Logo', 'nioland'),
                'required' => array( 'enable_woocommerce_deals', '=', true ), 
            ),
            array(
                'id'       => 'dbanner_title',
                'type'     => 'text',
                'title'    => esc_html__( 'Title', 'nioland' ),
                'default' => esc_html__('MEGA DEAL', 'nioland') , 
                'required' => array( 'enable_woocommerce_deals', '=', true ), 
            ),
            array(
                'id'       => 'dbanner_decription',
                'type'     => 'text',
                'title'    => esc_html__( 'Content', 'nioland' ),
                'default' => esc_html__('Hurry and get discounts on selected products up to 60%', 'nioland') ,
                'required' => array( 'enable_woocommerce_deals', '=', true ), 
            ),
            array(
                'id'       => 'dbanner_deals_date',
                'type'     => 'text',
                'title'    => esc_html__( 'Deals Date', 'nioland' ),
                'desc' => 'Example ( Enter Deals Date End Time Like this 2024-10-08 15:00:00)',
                'default' => esc_html__('2024-10-08 15:00:00', 'nioland') ,
                'required' => array( 'enable_woocommerce_deals', '=', true ), 
            ),
        ),
    )
);
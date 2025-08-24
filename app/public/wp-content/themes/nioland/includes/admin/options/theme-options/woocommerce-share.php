<?php
/*
=======================
 Woocommerce Settings
=======================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Woocommerce Share Settings', 'nioland' ),
        'id'     => 'woocommerce_share_settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'icon'   => 'el el-shopping-cart-sign',
        'subsection' => true ,
        'fields' => array( 
            array(
                'id' => 'facebook',
                'type' => 'section',
                'title' => __('Facebook', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id' => 'twitter',
                'type' => 'section',
                'title' => __('Twitter', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id' => 'skype',
                'type' => 'section',
                'title' => __('Skype', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id' => 'telegram',
                'type' => 'section',
                'title' => __('Telegram', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id' => 'instagram',
                'type' => 'section',
                'title' => __('Instagram', 'nioland'),
                'indent' => true 
            ),  
            array(
                'id' => 'whatsup',
                'type' => 'section',
                'title' => __('Whatsup', 'nioland'),
                'indent' => true 
            ),  
        ),
    )
);
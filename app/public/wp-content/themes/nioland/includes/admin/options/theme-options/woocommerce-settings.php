<?php
/*
=======================
 Woocommerce Settings
=======================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Woocommerce Settings', 'nioland' ),
        'id'     => 'woocommerce_settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'icon'   => 'el el-shopping-cart-sign',
        'fields' => array(

            array(
                'id' => 'woocommerce-archive-settings',
                'type' => 'section',
                'title' => __('Woocommerce Archive  Settings', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id'       => 'disable_mini_cart',
                'type'     => 'switch', 
                'title'    => __('Mini Cart Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
            ),  
            array(
                'id'       => 'grid_list_vide_enable',
                'type'     => 'switch', 
                'title'    => __('Grid / List View Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
            ),  
            array(
                'id'       => 'per_page_enable',
                'type'     => 'switch', 
                'title'    => __('Select Products Per Page View Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
            ),   
            array(
                'id'       => 'active_filters',
                'type'     => 'switch', 
                'title'    => __('Active Filter Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
            ),
            
            array(
                'id'       => 'recently_viewd_poducts',
                'type'     => 'switch', 
                'title'    => __('Recently Viewed Products Enable  / Disable In Shop Page', 'nioland'),
                'default'  => true,
            ),
            array(
                'id'       => 'recent_title',
                'type'     => 'text',
                'title'    => esc_html__( 'Recently Viewd Products Title', 'nioland' ),
                'default' => esc_html__('Recently Viewd Products', 'nioland') ,
                'required' => array('recently_viewd_poducts', '=', true),
            ),
            
            array(
                'id' => 'woocommerce-single-settings',
                'type' => 'section',
                'title' => __('Woocommerce Single  Settings', 'nioland'),
                'indent' => true 
            ),  
            array(
                'id'    => 'product_single_style',
                'type'  => 'select',
                'title' => esc_html__( 'Product Single Style' , 'nioland' ),
                'options'  => array(
                    'style_one' => esc_html__( 'Style One (Default)', 'nioland' ),
                    'style_two' => esc_html__( 'Style Two', 'nioland' ),
                    'style_three' => esc_html__( 'Style Three ', 'nioland' ),
                    'style_four' => esc_html__( 'Style Four ', 'nioland' ),
                ),
                'default'  => 'style_one',
            ),

            array(
                'id'       => 'product_paginaion_type',
                'type'     => 'button_set',
                'title'    => __('Pagination , Load More or Infinite Product Scroll', 'nioland'),
                //Must provide key => value pairs for options
                'options' => array(
                    'pagination' => esc_html__( 'Woocommerce Product Pagination', 'nioland' ),
                    'loadmore' => esc_html__( 'Woocommerce Product Loadmore', 'nioland' ), 
                    'infinite' => esc_html__( 'Woocommerce Product Infinite Scroll', 'nioland' ),
                 ), 
                'default' => 'pagination'
            ),

            array(
                'id' => 'woocommerce-related-settings',
                'type' => 'section',
                'title' => __('Related Posts', 'nioland'),
                'indent' => true 
            ), 
            array(
                'id'       => 'related_post_count_woo',
                'type'     => 'text',
                'title'    => esc_html__( 'Related Post Count', 'nioland' ),
                'default' => esc_html__('3', 'nioland') ,
            ),
            
            array(
                'id' => 'woocommerce-deals-settings',
                'type' => 'section',
                'title' => __('Deals Text Changing', 'nioland'),
                'indent' => true 
            ), 
           
            
            array(
                'id'       => 'deal_day',
                'type'     => 'text',
                'title'    => esc_html__( 'Days', 'nioland' ),
                'default' => esc_html__('Days', 'nioland') ,
            ),
            array(
                'id'       => 'deal_hours',
                'type'     => 'text',
                'title'    => esc_html__( 'Hours', 'nioland' ),
                'default' => esc_html__('Hours', 'nioland') ,
            ),
            array(
                'id'       => 'deal_min',
                'type'     => 'text',
                'title'    => esc_html__( 'Minutes', 'nioland' ),
                'default' => esc_html__('Mins', 'nioland') ,
            ),
            array(
                'id'       => 'deal_sec',
                'type'     => 'text',
                'title'    => esc_html__( 'Secs', 'nioland' ),
                'default' => esc_html__('Secs', 'nioland') ,
            ),   
            
        ),
    )
);
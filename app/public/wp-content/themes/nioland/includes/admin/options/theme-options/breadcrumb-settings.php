<?php
/*
====================
Breadcrumb Settings
====================
*/

Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Breadcrumb Settings', 'nioland' ),
            'id'     => 'breadcrumb_settings',
            'desc'   => esc_html__( '', 'nioland' ), 
            'icon'   => 'el el-wrench',
            'fields' => array(
                
                array(
                    'id'       => 'bdhomes',
                    'type'     => 'text', 
                    'default'  =>  __('Home', 'nioland'),
                    'title'    => __('Breadcrumb Home Text', 'nioland'),
                ), 
                array(
                    'id'       => 'service_bdlinks',
                    'type'     => 'text', 
                    'default'  =>  __('#', 'nioland'),
                    'title'    => __('Service Breadcrumb Link', 'nioland'),
                ),

                array(
                    'id'       => 'service_bdnames',
                    'type'     => 'text', 
                    'default'  =>  __('Services', 'nioland'),
                    'title'    => __('Service Breadcrumb Text', 'nioland'),
                ),

                   
                array(
                    'id'       => 'portfolio_bdlinks',
                    'type'     => 'text', 
                    'default'  =>  __('#', 'nioland'),
                    'title'    => __('Portfolio Breadcrumb Link', 'nioland'),
                ),


                array(
                    'id'       => 'portfolio_bdnames',
                    'type'     => 'text', 
                    'default'  =>  __('Portfolios', 'nioland'),
                    'title'    => __('Portfolio Breadcrumb Text', 'nioland'),
                ),
 
        ),
));
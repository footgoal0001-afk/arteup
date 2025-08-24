<?php
/*
=======================
 Woocommerce Settings
=======================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Job Settings', 'nioland' ),
        'id'     => 'job-settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'icon'   => 'el el-wrench',
        //'subsection' => true ,
        'fields' => array(  

            array(
                'id'    => 'page_header_alignment_job',
                'type'  => 'select',
                'title' => esc_html__( 'Page Header Alignment Job Page' , 'nioland' ),
                'options'  => array(
                    'text-start' => esc_html__( 'Text Start', 'nioland' ),
                    'text-center' => esc_html__( 'Text Center', 'nioland' ),
                    'text-end' => esc_html__( 'Text End ', 'nioland' ), 
                ),
                'default'  => 'text-start',
            ),
            array(
                'id'    => 'page_header_alignment_job_single',
                'type'  => 'select',
                'title' => esc_html__( 'Page Header Alignment Job Single' , 'nioland' ),
                'options'  => array(
                    'text-start' => esc_html__( 'Text Start', 'nioland' ),
                    'text-center' => esc_html__( 'Text Center', 'nioland' ),
                    'text-end' => esc_html__( 'Text End ', 'nioland' ), 
                ),
                'default'  => '',
            ),
            array(
                'id'       => 'jobbreadcrumb_enable',
                'type'     => 'switch', 
                'title'    => __('Breadcrumb Enable / Disable', 'nioland'),
                'default'  => true,
                'required' => array( 'page_header_enable', '=', true ),
            ),

            array(
                'id'       => 'job_listing_style',
                'type'     => 'button_set',
                'title'    => __('Job Listing Style', 'nioland'),
                //Must provide key => value pairs for options
                'options' => array(
                    'style_one' => esc_html__( 'Job Card Style One', 'nioland' ),
                    'style_two' => esc_html__( 'Job Card Style Two', 'nioland' ),
                 ), 
                'default' => 'style_one'
            ),
            array(
                'id'       => 'job_listing_single_layout',
                'type'     => 'button_set',
                'title'    => __('Job Listing Single Layout', 'nioland'),
                //Must provide key => value pairs for options
                'options' => array(
                    'style_one' => esc_html__( 'Job Layout Type One', 'nioland' ),
                    'style_two' => esc_html__( 'Job Layout Type Two', 'nioland' ), 
                 ), 
                'default' => 'style_one'
            ),
            array(
                'id'       => 'job_listing_single_style',
                'type'     => 'button_set',
                'title'    => __('Job Listing Single Style', 'nioland'),
                //Must provide key => value pairs for options
                'options' => array(
                    'style_one' => esc_html__( 'Job Single Type One', 'nioland' ),
                    'style_two' => esc_html__( 'Job Single Type Two', 'nioland' ), 
                 ), 
                'default' => 'style_one'
            ),
        ),
    )
);
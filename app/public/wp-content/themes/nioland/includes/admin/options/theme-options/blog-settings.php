<?php
/*
====================
Blog Settings
====================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Blog  Settings', 'nioland' ),
            'id'     => 'blog_settings_all',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-edit',
            'fields' => array(
                array(
                    'id' => 'blog_page_sections',
                    'type' => 'section',
                    'title' => __('Blog Settings', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'cat_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Category Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable category in blog single', 'nioland'),
                ),
                array(
                    'id'       => 'excerpt_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Excerpt Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable excerpt in Blog page', 'nioland'),
                ),
                array(
                    'id'       => 'authour_image_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Authour Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable authour in Blog page', 'nioland'),
                ),
                array(
                    'id'       => 'authour_name_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Authour Name Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable authour name in Blog page', 'nioland'),
                ),
                array(
                    'id'       => 'date_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Date Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable date in Blog page', 'nioland'),
                ),
                array(
                    'id'       => 'comment_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Comment Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable comment in Blog Page', 'nioland'),
                ),
                array(
                    'id' => 'blog_singe_section',
                    'type' => 'section',
                    'title' => __('Blog Single Settings', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'    => 'blog_single_type',
                    'type'  => 'select',
                    'title' => esc_html__( 'Blog Single Type' , 'nioland' ),
                    'options'  => array(
                        'single_stye_one' => esc_html__( 'Style One', 'nioland' ),
                        'single_stye_two' => esc_html__( 'Style Two', 'nioland' ), 
                    ),
                    'default'  => 'single_stye_one',
                ),
                array(
                    'id'       => 'feature_image_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Feature Image Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable Featured Image in blog single', 'nioland'),
                ),
                array(
                    'id'       => 'bcategory_enable',
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Category Enable / Disable', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable Category in blog single', 'nioland'),
                ),
                array(
                    'id'       => 'tag_disable', 
                    'type'     => 'switch', 
                    'default'  => true,
                    'title'    => __('Tag Enable / Disable', 'nioland'),
                    'desc'       => esc_html__('This is used to enable and disable Tags in blog single', 'nioland'),
                ),

                array(
                    'id'       => 'share_disable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Share Enable / Disable ', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable Share in blog single', 'nioland'),
                ),

                array(
                    'id'       => 'authour_detail_disable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Authour Details Enable / Disable ', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable Authout details in blog single', 'nioland'),
                ),
            
                array(
                    'id'       => 'next_prev_enable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Post Navigation Enable / Disable ', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable Post Navigation in blog single', 'nioland'),
                ),
                array(
                    'id' => 'blog_page_sections_related',
                    'type' => 'section',
                    'title' => __('Blog Settings', 'nioland'),
                    'indent' => true ,
                ),
                array(
                    'id'       => 'relatedpost_enable',
                    'type'     => 'switch', 
                    'default'  => false,
                    'title'    => __('Related Post Enable / Disable ', 'nioland'),
                    'desc'       => esc_html__( 'This is used to enable and disable related post in blog single', 'nioland'),
                ),
                array(
                    'id'       => 'related_post_title',
                    'type'     => 'text', 
                    'default'  =>  __('Related Posts', 'nioland'),
                    'title'    => __('Related Post Title', 'nioland'),
                    'required' => [ 'relatedpost_enable', '=', true ],
                ),
                array(
                    'id'       => 'related_post_count',
                    'type'     => 'text', 
                    'default'  =>  __('4', 'nioland'),
                    'title'    => __('Related Post Count', 'nioland'),
                    'required' => [ 'relatedpost_enable', '=', true ],
                ),
            )
        )
    );
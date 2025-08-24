<?php
/*
=================================
Mobile Header Settings
==================================
*/
Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Mobile Menu Color Settings', 'nioland' ),
        'id'     => 'mobilemenu_color_settings',
        'desc'   => esc_html__( '', 'nioland' ),
        'subsection' => true, // Enable subsection
        'icon'   => 'el el-brush',
        'fields' => array(
            array(         
                'id'       => 'mob_m_bg',
                'type'     => 'background',
                'title'    => __('Mobile Menu Background', 'nioland'), 
                'output'    => array('.mobile_menu_box .menu-box'),
            ),   
            array(
                'id'       => 'mob_m_overlay_bg',
                'type'     => 'color',
                'title'    => __('Mobile Menu Overlay Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .menu-backdrop'),
            ),
            array(
                'id'       => 'mob_m_colorone',
                'type'     => 'color',
                'title'    => __('Close Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>'.mobile_menu_box .close-btn i'),
            ),
            array(
                'id'       => 'mob_m_coloronet',
                'type'     => 'color',
                'title'    => __('Close Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' =>'.mobile_menu_box .close-btn i'),
            ),
            array(
                'id'       => 'mob_m_colortwo',
                'type'     => 'color',
                'title'    => __('Search Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' =>'.mobile_menu_box .menu-box .simple_search input  , .mobile_menu_box .menu-box .simple_search input:hover'),
            ),
            array(
                'id'       => 'mob_m_colorthree',
                'type'     => 'color',
                'title'    => __('Search Icon Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' =>'.mobile_menu_box .menu-box .simple_search i'),
            ),
            array(
                'id'       => 'mob_m_colorfour',
                'type'     => 'color',
                'title'    => __('Search Color ', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('.mobile_menu_box .menu-box .simple_search input , .mobile_menu_box .menu-box .simple_search input::placeholder'),
            ),
            array(
                'id'       => 'mob_m_colorfive',
                'type'     => 'color',
                'title'    => __('Search Button Color ', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('.mobile_menu_box .menu-box .simple_search .sch_btn'),
            ),
            array(
                'id'       => 'mob_m_colorsix',
                'type'     => 'color',
                'title'    => __('Search Button Bg Color ', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .menu-box .simple_search .sch_btn' ,
                'border-color' => '.mobile_menu_box .menu-box .simple_search .sch_btn'),
            ),

            array(
                'id'       => 'mob_m_colorseven',
                'type'     => 'color',
                'title'    => __('Menu Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .navigation_menu ul.navbar_nav > li > a , .mobile_menu_box .navigation_menu ul.navbar_nav > li ul li a'),
            ), 
            array(
                'id'       => 'mob_m_colorsevean',
                'type'     => 'color',
                'title'    => __('Menu Active / Hover Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .navigation_menu ul.navbar_nav > li.current-menu-item > a , .mobile_menu_box .navigation_menu ul.navbar_nav > li:hover > a ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li.current-menu-item > a , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li:hover > a ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul > li  > ul  > li.current-menu-item > a , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul > li  > ul  > li:hover > a'),
            ),
            array(
                'id'       => 'menubgcolorhover',
                'type'     => 'color',
                'title'    => __('Menu Hover Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .navigation_menu ul.navbar_nav li a:hover'),
            ),
            array(
                'id'       => 'menubghover',
                'type'     => 'color',
                'title'    => __('Menu Hover background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .navigation_menu ul.navbar_nav li a:hover'),
            ),
            
            array(
                'id'       => 'mob_m_colorei',
                'type'     => 'color',
                'title'    => __('Dropdown Arrow Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .navigation_menu ul.navbar_nav  li .dropdown-btn'),
            ),
            array(
                'id'       => 'mob_m_coloreise',
                'type'     => 'color',
                'title'    => __('Dropdown Arrow Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .navigation_menu ul.navbar_nav li .dropdown-btn  '),
                
            ),
            array(
                'id'       => 'mob_m_coloreisebr',
                'type'     => 'color',
                'title'    => __('Dropdown Arrow Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' => '.mobile_menu_box .navigation_menu ul.navbar_nav li .dropdown-btn '),
            ),
            array(
                'id'       => 'mob_menu_droactc',
                'type'     => 'color',
                'title'    => __('Dropdown Arrow Active Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .navigation_menu ul.navbar_nav > li.current-menu-item > .dropdown-btn 
                , .mobile_menu_box .navigation_menu ul.navbar_nav > li:hover > .dropdown-btn , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li.current-menu-item > .dropdown-btn , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li.current-menu-item > .dropdown-btn '),
            ),
            array(
                'id'       => 'mob_menu_droact',
                'type'     => 'color',
                'title'    => __('Dropdown Arrow Active Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .navigation_menu ul.navbar_nav > li.current-menu-item > .dropdown-btn , .mobile_menu_box .navigation_menu ul.navbar_nav > li:hover > .dropdown-btn , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li.current-menu-item > .dropdown-btn  , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li.current-menu-item > .dropdown-btn' ,
                'border-color' => '.mobile_menu_box .navigation_menu ul.navbar_nav > li.current-menu-item > .dropdown-btn  , .mobile_menu_box .navigation_menu ul.navbar_nav > li:hover > .dropdown-btn , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li.current-menu-item > .dropdown-btn  , .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li:hover > .dropdown-btn ,
                .mobile_menu_box .navigation_menu ul.navbar_nav > li  > ul  > li  > ul  > li.current-menu-item > .dropdown-btn'),
            ),
            
            array(
                'id'       => 'con_icon_color',
                'type'     => 'color',
                'title'    => __('Contact Icon Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.cnt i'),
            ),
            array(
                'id'       => 'con_color',
                'type'     => 'color',
                'title'    => __('Contact Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.cnt'),
            ),

            array(
                'id'       => 'btnone_color',
                'type'     => 'color',
                'title'    => __('Button 1 Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_one'),
            ),
            array(
                'id'       => 'btnonebg_color',
                'type'     => 'color',
                'title'    => __('Button 1 Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_one' , 
                'border-color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_one'),
            ),


            array(
                'id'       => 'btntwo_color',
                'type'     => 'color',
                'title'    => __('Button 2 Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_two'),
            ),
            array(
                'id'       => 'btnbgtwo_color',
                'type'     => 'color',
                'title'    => __('Button 2 Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_two' , 
                'border-color' => '.mobile_menu_box .mobile-header-info-wrap .single-mobile-header-info a.theme_btn.tp_two'),
            ),

            array(
                'id'       => 'media_color',
                'type'     => 'color',
                'title'    => __('Media Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('color' => '.mobile_menu_box .social-icons ul li .m_icon'),
            ),
            array(
                'id'       => 'mediabg_color',
                'type'     => 'color',
                'title'    => __('Media Background Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('background' => '.mobile_menu_box .social-icons ul li .m_icon' , 
                'border-color' => '.mobile_menu_box .social-icons ul li .m_icon'),
            ),

            array(
                'id'       => 'bordercolormobile',
                'type'     => 'color',
                'title'    => __('Border Color', 'nioland'),  
                'validate' => 'color', 
                'output'    => array('border-color' => '.mobile_menu_box .navigation_menu ul.navbar_nav  li , .mobile_menu_box .mobile-header-info-wrap'),
            ),

        )
    )
);


 
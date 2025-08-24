<?php
/**
 * VW Charity NGO Theme Customizer
 *
 * @package VW Charity NGO
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function vw_charity_ngo_custom_controls() {

    load_template( trailingslashit( get_template_directory() ) . '/inc/custom-controls.php' );
}
add_action( 'customize_register', 'vw_charity_ngo_custom_controls' );

function vw_charity_ngo_customize_register( $wp_customize ) {

	load_template( trailingslashit( get_template_directory() ) . '/inc/icon-picker.php' );

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'blogname', array( 
		'selector' => '.logo .site-title a', 
	 	'render_callback' => 'vw_charity_ngo_customize_partial_blogname', 
	)); 

	$wp_customize->selective_refresh->add_partial( 'blogdescription', array( 
		'selector' => 'p.site-description', 
		'render_callback' => 'vw_charity_ngo_customize_partial_blogdescription', 
	));

	//add home page setting pannel
	$VWCharityNGOParentPanel = new VW_Charity_NGO_WP_Customize_Panel( $wp_customize, 'vw_charity_ngo_panel_id', array(
		'capability' => 'edit_theme_options',
		'theme_supports' => '',
		'title' => esc_html__( 'VW Settings', 'vw-charity-ngo' ),
		'priority' => 10,
	));

	$wp_customize->add_panel( $VWCharityNGOParentPanel );

	$HomePageParentPanel = new VW_Charity_NGO_WP_Customize_Panel( $wp_customize, 'vw_charity_ngo_homepage_panel', array(
		'title' => __( 'Homepage Settings', 'vw-charity-ngo' ),
		'panel' => 'vw_charity_ngo_panel_id',
	));

	$wp_customize->add_panel( $HomePageParentPanel );

	//Topbar section
	$wp_customize->add_section('vw_charity_ngo_topbar',array(
		'title'	=> __('Topbar Section','vw-charity-ngo'),
		'description'	=> __('Add TopBar Content here','vw-charity-ngo'),
		'priority'	=> null,
		'panel' => 'vw_charity_ngo_homepage_panel',
	));

   	// Header Background color
	$wp_customize->add_setting('vw_charity_ngo_header_background_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_header_background_color', array(
		'label'    => __('Header Background Color', 'vw-charity-ngo'),
		'section'  => 'header_image',
	)));

	$wp_customize->add_setting('vw_charity_ngo_header_img_position',array(
	  'default' => 'center top',
	  'transport' => 'refresh',
	  'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_header_img_position',array(
		'type' => 'select',
		'label' => __('Header Image Position','vw-charity-ngo'),
		'section' => 'header_image',
		'choices' 	=> array(
			'left top' 		=> esc_html__( 'Top Left', 'vw-charity-ngo' ),
			'center top'   => esc_html__( 'Top', 'vw-charity-ngo' ),
			'right top'   => esc_html__( 'Top Right', 'vw-charity-ngo' ),
			'left center'   => esc_html__( 'Left', 'vw-charity-ngo' ),
			'center center'   => esc_html__( 'Center', 'vw-charity-ngo' ),
			'right center'   => esc_html__( 'Right', 'vw-charity-ngo' ),
			'left bottom'   => esc_html__( 'Bottom Left', 'vw-charity-ngo' ),
			'center bottom'   => esc_html__( 'Bottom', 'vw-charity-ngo' ),
			'right bottom'   => esc_html__( 'Bottom Right', 'vw-charity-ngo' ),
		),
	));

	$wp_customize->add_setting( 'vw_charity_ngo_topbar_hide_show',
       array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_topbar_hide_show',
       array(
      'label' => esc_html__( 'Show / Hide Topbar','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_topbar'
    )));

    $wp_customize->add_setting('vw_charity_ngo_topbar_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_topbar_padding_top_bottom',array(
		'label'	=> __('Topbar Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_topbar',
		'type'=> 'text'
	));

    //Sticky Header
	$wp_customize->add_setting( 'vw_charity_ngo_sticky_header',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_sticky_header',array(
        'label' => esc_html__( 'Show / Hide Sticky Header','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_topbar'
    )));

    $wp_customize->add_setting('vw_charity_ngo_sticky_header_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_sticky_header_padding',array(
		'label'	=> __('Sticky Header Padding','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_topbar',
		'type'=> 'text'
	));

    //Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_address',array( 
		'selector' => '#top-bar span', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_address', 
	));

    $wp_customize->add_setting('vw_charity_ngo_topbar_location_icon',array(
		'default'	=> 'fas fa-map-marker-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_topbar_location_icon',array(
		'label'	=> __('Add Location Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_topbar_location_icon',
		'type'		=> 'icon'
	)));
	
	$wp_customize->add_setting('vw_charity_ngo_address',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control('vw_charity_ngo_address',array(
		'label'	=> __('Add Location','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_address',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_contact_no_icon',array(
		'default'	=> 'fas fa-mobile-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_contact_no_icon',array(
		'label'	=> __('Add Contact Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_contact_no_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('vw_charity_ngo_contact',array(
		'default'	=> '',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_phone_number'
	));	
	$wp_customize->add_control('vw_charity_ngo_contact',array(
		'label'	=> __('Add Contact Details','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_contact',
		'type'		=> 'text'
	));	

	$wp_customize->add_setting('vw_charity_ngo_email_address_icon',array(
		'default'	=> 'fa fa-envelope',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_email_address_icon',array(
		'label'	=> __('Add Email Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_email_address_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('vw_charity_ngo_email',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_email'
	));	
	$wp_customize->add_control('vw_charity_ngo_email',array(
		'label'	=> __('Add Email Address','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_email',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_text',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control('vw_charity_ngo_text',array(
		'label'	=> __('Button Text','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_text',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_link',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control('vw_charity_ngo_link',array(
		'label'	=> __('Button Link','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_topbar',
		'setting'	=> 'vw_charity_ngo_link',
		'type'		=> 'text'
	));

	//Menus Settings
	$wp_customize->add_section( 'vw_charity_ngo_menu_section' , array(
    	'title' => __( 'Menus Settings', 'vw-charity-ngo' ),
		'panel' => 'vw_charity_ngo_homepage_panel'
	) );

	$wp_customize->add_setting('vw_charity_ngo_navigation_menu_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_navigation_menu_font_size',array(
		'label'	=> __('Menus Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_menu_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_navigation_menu_font_weight',array(
        'default' => 700,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_navigation_menu_font_weight',array(
        'type' => 'select',
        'label' => __('Menus Font Weight','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_menu_section',
        'choices' => array(
        	'100' => __('100','vw-charity-ngo'),
            '200' => __('200','vw-charity-ngo'),
            '300' => __('300','vw-charity-ngo'),
            '400' => __('400','vw-charity-ngo'),
            '500' => __('500','vw-charity-ngo'),
            '600' => __('600','vw-charity-ngo'),
            '700' => __('700','vw-charity-ngo'),
            '800' => __('800','vw-charity-ngo'),
            '900' => __('900','vw-charity-ngo'),
        ),
	) );

	// text trasform
	$wp_customize->add_setting('vw_charity_ngo_menu_text_transform',array(
		'default'=> 'Capitalize',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_menu_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Menu Text Transform','vw-charity-ngo'),
		'choices' => array(
            'Uppercase' => __('Uppercase','vw-charity-ngo'),
            'Capitalize' => __('Capitalize','vw-charity-ngo'),
            'Lowercase' => __('Lowercase','vw-charity-ngo'),
        ),
		'section'=> 'vw_charity_ngo_menu_section',
	));

	$wp_customize->add_setting('vw_charity_ngo_menus_item_style',array(
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_menus_item_style',array(
        'type' => 'select',
        'section' => 'vw_charity_ngo_menu_section',
		'label' => __('Menu Item Hover Style','vw-charity-ngo'),
		'choices' => array(
            'None' => __('None','vw-charity-ngo'),
            'Zoom In' => __('Zoom In','vw-charity-ngo'),
        ),
	) );

	$wp_customize->add_setting('vw_charity_ngo_header_menus_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_header_menus_color', array(
		'label'    => __('Menus Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_menu_section',
	)));

	$wp_customize->add_setting('vw_charity_ngo_header_menus_hover_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_header_menus_hover_color', array(
		'label'    => __('Menus Hover Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_menu_section',
	)));

	$wp_customize->add_setting('vw_charity_ngo_header_submenus_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_header_submenus_color', array(
		'label'    => __('Sub Menus Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_menu_section',
	)));

	$wp_customize->add_setting('vw_charity_ngo_header_submenus_hover_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_header_submenus_hover_color', array(
		'label'    => __('Sub Menus Hover Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_menu_section',
	)));

	//Social links
	$wp_customize->add_section(
		'vw_charity_ngo_social_links', array(
			'title'		=>	__('Social Links', 'vw-charity-ngo'),
			'priority'	=>	null,
			'panel'		=>	'vw_charity_ngo_homepage_panel'
		));

	$wp_customize->add_setting('vw_charity_ngo_social_icons',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icons',array(
		'label' =>  __('Steps to setup social icons','vw-charity-ngo'),
		'description' => __('<p>1. Go to Dashboard >> Appearance >> Widgets</p>
			<p>2. Add Vw Social Icon Widget in Social Icon Widget area.</p>
			<p>3. Add social icons url and save.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_social_links',
		'type'=> 'hidden'
	));
	$wp_customize->add_setting('vw_charity_ngo_social_icon_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icon_btn',array(
		'description' => "<a target='_blank' href='". admin_url('widgets.php') ." '>Setup Social Icons</a>",
		'section'=> 'vw_charity_ngo_social_links',
		'type'=> 'hidden'
	));

	//Slider
	$wp_customize->add_section( 'vw_charity_ngo_slidersettings' , array(
    	'title'      => __( 'Slider Settings', 'vw-charity-ngo' ),
    	'description' => __('Free theme has 3 slides options, For unlimited slides and more options </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/premium-charity-wordpress-theme">GET PRO</a>','vw-charity-ngo'),
		'priority'   => null,
		'panel' => 'vw_charity_ngo_homepage_panel'
	) );

	$wp_customize->add_setting( 'vw_charity_ngo_slider_hide_show',
       array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_slider_hide_show',
       array(
      'label' => esc_html__( 'Show / Hide Slider','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_slidersettings'
    )));

    $wp_customize->add_setting('vw_charity_ngo_slider_type',array(
        'default' => 'Default slider',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	) );
	$wp_customize->add_control('vw_charity_ngo_slider_type', array(
        'type' => 'select',
        'label' => __('Slider Type','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_slidersettings',
        'choices' => array(
            'Default slider' => __('Default slider','vw-charity-ngo'),
            'Advance slider' => __('Advance slider','vw-charity-ngo'),
        ),
	));

	$wp_customize->add_setting('vw_charity_ngo_advance_slider_shortcode',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_advance_slider_shortcode',array(
		'label'	=> __('Add Slider Shortcode','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_slidersettings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_advance_slider'
	));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_charity_ngo_slider_hide_show',array(
		'selector'        => '#slider .inner_carousel h1',
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_slider_hide_show',
	));

	for ( $count = 1; $count <= 3; $count++ ) {
		// Add color scheme setting and control.
		$wp_customize->add_setting( 'vw_charity_ngo_slider_page' . $count, array(
			'default'           => '',
			'sanitize_callback' => 'vw_charity_ngo_sanitize_dropdown_pages'
		) );
		$wp_customize->add_control( 'vw_charity_ngo_slider_page' . $count, array(
			'label'    => __( 'Select Slide Image Page', 'vw-charity-ngo' ),
			'description' => __('Slider image size (1500 x 765)','vw-charity-ngo'),
			'section'  => 'vw_charity_ngo_slidersettings',
			'type'     => 'dropdown-pages',
			'active_callback' => 'vw_charity_ngo_default_slider'
		) );
	}

	$wp_customize->add_setting('vw_charity_ngo_slider_button_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_slider_button_text',array(
		'label'	=> __('Add Slider Button Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'READ MORE', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_slidersettings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_default_slider'
	));

	$wp_customize->add_setting('vw_charity_ngo_top_button_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('vw_charity_ngo_top_button_url',array(
		'label'	=> __('Add Button URL','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_slidersettings',
		'setting'	=> 'vw_charity_ngo_top_button_url',
		'type'	=> 'url',
		'active_callback' => 'vw_charity_ngo_default_slider'
	));

	//content layout
	$wp_customize->add_setting('vw_charity_ngo_slider_content_option',array(
        'default' => 'Left',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Image_Radio_Control($wp_customize, 'vw_charity_ngo_slider_content_option', array(
        'type' => 'select',
        'label' => __('Slider Content Layouts','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_slidersettings',
        'choices' => array(
            'Left' => esc_url(get_template_directory_uri()).'/images/slider-content1.png',
            'Center' => esc_url(get_template_directory_uri()).'/images/slider-content2.png',
            'Right' => esc_url(get_template_directory_uri()).'/images/slider-content3.png',
    ),'active_callback' => 'vw_charity_ngo_default_slider'
    )));

    //Slider content padding
    $wp_customize->add_setting('vw_charity_ngo_slider_content_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_slider_content_padding_top_bottom',array(
		'label'	=> __('Slider Content Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in %. Example:20%','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '50%', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_slidersettings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_default_slider'
	));

	$wp_customize->add_setting('vw_charity_ngo_slider_content_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_slider_content_padding_left_right',array(
		'label'	=> __('Slider Content Padding Left Right','vw-charity-ngo'),
		'description'	=> __('Enter a value in %. Example:20%','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '50%', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_slidersettings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_default_slider'
	));

    //Slider excerpt
	$wp_customize->add_setting( 'vw_charity_ngo_slider_excerpt_number', array(
		'default'              => 30,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_slider_excerpt_number', array(
		'label'       => esc_html__( 'Slider Excerpt length','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_slidersettings',
		'type'        => 'range',
		'settings'    => 'vw_charity_ngo_slider_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),'active_callback' => 'vw_charity_ngo_default_slider'
	) );

	//Opacity
	$wp_customize->add_setting('vw_charity_ngo_slider_opacity_color',array(
      'default'              => '',
      'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control( 'vw_charity_ngo_slider_opacity_color', array(
	'label'       => esc_html__( 'Slider Image Opacity','vw-charity-ngo' ),
	'section'     => 'vw_charity_ngo_slidersettings',
	'type'        => 'select',
	'settings'    => 'vw_charity_ngo_slider_opacity_color',
	'choices' => array(
      '0' =>  esc_attr(__('0','vw-charity-ngo')),
      '0.1' =>  esc_attr(__('0.1','vw-charity-ngo')),
      '0.2' =>  esc_attr(__('0.2','vw-charity-ngo')),
      '0.3' =>  esc_attr(__('0.3','vw-charity-ngo')),
      '0.4' =>  esc_attr(__('0.4','vw-charity-ngo')),
      '0.5' =>  esc_attr(__('0.5','vw-charity-ngo')),
      '0.6' =>  esc_attr(__('0.6','vw-charity-ngo')),
      '0.7' =>  esc_attr(__('0.7','vw-charity-ngo')),
      '0.8' =>  esc_attr(__('0.8','vw-charity-ngo')),
      '0.9' =>  esc_attr(__('0.9','vw-charity-ngo'))
	),'active_callback' => 'vw_charity_ngo_default_slider'
	));

	//Slider height
	$wp_customize->add_setting('vw_charity_ngo_slider_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_slider_height',array(
		'label'	=> __('Slider Height','vw-charity-ngo'),
		'description'	=> __('Specify the slider height (px).','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '500px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_slidersettings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_default_slider'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_slider_speed', array(
		'default'  => 4000,
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_float'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_slider_speed', array(
		'label' => esc_html__('Slider Transition Speed','vw-charity-ngo'),
		'section' => 'vw_charity_ngo_slidersettings',
		'type'  => 'number',
		'active_callback' => 'vw_charity_ngo_default_slider'
	) );

	//Scholarship
	$wp_customize->add_section( 'vw_charity_ngo_scholarship' , array(
    	'title'      => __( 'Scholarship Section', 'vw-charity-ngo' ),
    	'description' => __('For more options of the Scholarship section</br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/premium-charity-wordpress-theme">GET PRO</a>','vw-charity-ngo'),
		'priority'   => null,
		'panel' => 'vw_charity_ngo_homepage_panel'
	) );

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'vw_charity_ngo_scholarship_excerpt_number', array( 
		'selector' => '.scholarship-box h2 a', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_scholarship_excerpt_number',
	));

	for ( $count = 1; $count <= 3; $count++ ) {
		// Add color scheme setting and control.
		$wp_customize->add_setting( 'vw_charity_ngo_scholarship_page' . $count, array(
			'default'           => '',
			'sanitize_callback' => 'vw_charity_ngo_sanitize_dropdown_pages'
		) );
		$wp_customize->add_control( 'vw_charity_ngo_scholarship_page' . $count, array(
			'label'    => __( 'Select Scholarship Page', 'vw-charity-ngo' ),
			'section'  => 'vw_charity_ngo_scholarship',
			'type'     => 'dropdown-pages'
		) );
	}

	//Scholarship excerpt
	$wp_customize->add_setting( 'vw_charity_ngo_scholarship_excerpt_number', array(
		'default'              => 30,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_scholarship_excerpt_number', array(
		'label'       => esc_html__( 'Scholarship Excerpt length','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_scholarship',
		'type'        => 'range',
		'settings'    => 'vw_charity_ngo_scholarship_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	//What We Do
	$wp_customize->add_section( 'vw_charity_ngo_what_do' , array(
    	'title'      => __( 'What we do Section', 'vw-charity-ngo' ),
    	'description' => __('For more options of the What We Do section</br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/premium-charity-wordpress-theme">GET PRO</a>','vw-charity-ngo'),
		'priority'   => null,
		'panel' => 'vw_charity_ngo_homepage_panel'
	) );

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'vw_charity_ngo_what_title', array( 
		'selector' => '#what-do h3', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_what_title',
	));

	$wp_customize->add_setting('vw_charity_ngo_what_title',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control('vw_charity_ngo_what_title',array(
		'label'	=> __('Section Title','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_what_do',
		'setting'	=> 'vw_charity_ngo_what_title',
		'type'		=> 'text'
	));

	for ( $count = 1; $count <= 3; $count++ ) {
		// Add color scheme setting and control.
		$wp_customize->add_setting( 'vw_charity_ngo_what_do_page' . $count, array(
			'default'           => '',
			'sanitize_callback' => 'vw_charity_ngo_sanitize_dropdown_pages'
		) );
		$wp_customize->add_control( 'vw_charity_ngo_what_do_page' . $count, array(
			'label'    => __( 'Select What we do Page', 'vw-charity-ngo' ),
			'section'  => 'vw_charity_ngo_what_do',
			'type'     => 'dropdown-pages'
		) );
	}

	//What We Do excerpt
	$wp_customize->add_setting( 'vw_charity_ngo_what_we_do_excerpt_number', array(
		'default'              => 30,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_what_we_do_excerpt_number', array(
		'label'       => esc_html__( 'What We Do Excerpt length','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_what_do',
		'type'        => 'range',
		'settings'    => 'vw_charity_ngo_what_we_do_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	//how you help Section
	$wp_customize->add_section('vw_charity_ngo_how_you_help', array(
		'title'       => __('How You Help Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_how_you_help_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_how_you_help_text',array(
		'description' => __('<p>1. More options for how you help section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for how you help section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_how_you_help',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_how_you_help_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_how_you_help_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_how_you_help',
		'type'=> 'hidden'
	));

	//causes Section
	$wp_customize->add_section('vw_charity_ngo_causes', array(
		'title'       => __('Causes Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_causes_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_causes_text',array(
		'description' => __('<p>1. More options for causes section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for causes section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_causes',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_causes_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_causes_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_causes',
		'type'=> 'hidden'
	));

	//records Section
	$wp_customize->add_section('vw_charity_ngo_records', array(
		'title'       => __('Records Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_records_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_records_text',array(
		'description' => __('<p>1. More options for records section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for records section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_records',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_records_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_records_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_records',
		'type'=> 'hidden'
	));

	//donators Section
	$wp_customize->add_section('vw_charity_ngo_donators', array(
		'title'       => __('Donators Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_donators_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_donators_text',array(
		'description' => __('<p>1. More options for donators section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for donators section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_donators',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_donators_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_donators_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_donators',
		'type'=> 'hidden'
	));

	//events Section
	$wp_customize->add_section('vw_charity_ngo_events', array(
		'title'       => __('Events Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_events_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_events_text',array(
		'description' => __('<p>1. More options for events section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for events section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_events',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_events_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_events_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_events',
		'type'=> 'hidden'
	));

	//testimonials Section
	$wp_customize->add_section('vw_charity_ngo_testimonials', array(
		'title'       => __('Testimonials Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_testimonials_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_testimonials_text',array(
		'description' => __('<p>1. More options for testimonials section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for testimonials section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_testimonials',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_testimonials_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_testimonials_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_testimonials',
		'type'=> 'hidden'
	));

	//blog post Section
	$wp_customize->add_section('vw_charity_ngo_blog_post', array(
		'title'       => __('Blog Post Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_blog_post_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_blog_post_text',array(
		'description' => __('<p>1. More options for blog post section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for blog post section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_blog_post',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_blog_post_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_blog_post_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_blog_post',
		'type'=> 'hidden'
	));

	//newsletter Section
	$wp_customize->add_section('vw_charity_ngo_newsletter', array(
		'title'       => __('Newsletter Section', 'vw-charity-ngo'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-charity-ngo'),
		'priority'    => null,
		'panel'       => 'vw_charity_ngo_homepage_panel',
	));

	$wp_customize->add_setting('vw_charity_ngo_newsletter_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_newsletter_text',array(
		'description' => __('<p>1. More options for newsletter section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for newsletter section.</p>','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_newsletter',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('vw_charity_ngo_newsletter_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_newsletter_btn',array(
		'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_CHARITY_NGO_BUY_NOW).">More Info</a>",
		'section'=> 'vw_charity_ngo_newsletter',
		'type'=> 'hidden'
	));

	//Footer Text
	$wp_customize->add_section('vw_charity_ngo_footer',array(
		'title'	=> __('Footer','vw-charity-ngo'),
		'description' => __('For more options of the footer section</br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/premium-charity-wordpress-theme">GET PRO</a>','vw-charity-ngo'),
		'panel' => 'vw_charity_ngo_homepage_panel',
	));	

	$wp_customize->add_setting( 'vw_charity_ngo_footer_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_footer_hide_show',array(
      'label' => esc_html__( 'Show / Hide Footer','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_footer'
    )));

 	// font size
	$wp_customize->add_setting('vw_charity_ngo_button_footer_font_size',array(
		'default'=> 20,
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_footer_font_size',array(
		'label'	=> __('Footer Heading Font Size','vw-charity-ngo'),
  		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'vw_charity_ngo_footer',
	));

	$wp_customize->add_setting('vw_charity_ngo_button_footer_heading_letter_spacing',array(
		'default'=> 1,
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_footer_heading_letter_spacing',array(
		'label'	=> __('Heading Letter Spacing','vw-charity-ngo'),
  		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
	),
		'section'=> 'vw_charity_ngo_footer',
	));

	// text trasform
	$wp_customize->add_setting('vw_charity_ngo_button_footer_text_transform',array(
		'default'=> 'Uppercase',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_button_footer_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Heading Text Transform','vw-charity-ngo'),
		'choices' => array(
      'Uppercase' => __('Uppercase','vw-charity-ngo'),
      'Capitalize' => __('Capitalize','vw-charity-ngo'),
      'Lowercase' => __('Lowercase','vw-charity-ngo'),
    ),
		'section'=> 'vw_charity_ngo_footer',
	));

	$wp_customize->add_setting('vw_charity_ngo_footer_heading_weight',array(
        'default' => 600,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_heading_weight',array(
        'type' => 'select',
        'label' => __('Heading Font Weight','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'choices' => array(
        	'100' => __('100','vw-charity-ngo'),
            '200' => __('200','vw-charity-ngo'),
            '300' => __('300','vw-charity-ngo'),
            '400' => __('400','vw-charity-ngo'),
            '500' => __('500','vw-charity-ngo'),
            '600' => __('600','vw-charity-ngo'),
            '700' => __('700','vw-charity-ngo'),
            '800' => __('800','vw-charity-ngo'),
            '900' => __('900','vw-charity-ngo'),
        ),
	) );

	$wp_customize->add_setting('vw_charity_ngo_footer_template',array(
	  'default'	=> esc_html('vw_charity_ngo-footer-one'),
	  'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_template',array(
	      'label'	=> esc_html__('Footer style','vw-charity-ngo'),
	      'section'	=> 'vw_charity_ngo_footer',
	      'setting'	=> 'vw_charity_ngo_footer_template',
	      'type' => 'select',
	      'choices' => array(
	          'vw_charity_ngo-footer-one' => esc_html__('Style 1', 'vw-charity-ngo'),
	          'vw_charity_ngo-footer-two' => esc_html__('Style 2', 'vw-charity-ngo'),
	          'vw_charity_ngo-footer-three' => esc_html__('Style 3', 'vw-charity-ngo'),
	          'vw_charity_ngo-footer-four' => esc_html__('Style 4', 'vw-charity-ngo'),
	          'vw_charity_ngo-footer-five' => esc_html__('Style 5', 'vw-charity-ngo'),
	          )
	));

	$wp_customize->add_setting('vw_charity_ngo_footer_background_color', array(
		'default'           => '#000000',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_footer_background_color', array(
		'label'    => __('Footer Background Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_footer',
	)));

	$wp_customize->add_setting('vw_charity_ngo_footer_background_image',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'vw_charity_ngo_footer_background_image',array(
        'label' => __('Footer Background Image','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer'
	)));

	$wp_customize->add_setting('vw_charity_ngo_footer_img_position',array(
	  'default' => 'center center',
	  'transport' => 'refresh',
	  'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_img_position',array(
		'type' => 'select',
		'label' => __('Footer Image Position','vw-charity-ngo'),
		'section' => 'vw_charity_ngo_footer',
		'choices' 	=> array(
			'left top' 		=> esc_html__( 'Top Left', 'vw-charity-ngo' ),
			'center top'   => esc_html__( 'Top', 'vw-charity-ngo' ),
			'right top'   => esc_html__( 'Top Right', 'vw-charity-ngo' ),
			'left center'   => esc_html__( 'Left', 'vw-charity-ngo' ),
			'center center'   => esc_html__( 'Center', 'vw-charity-ngo' ),
			'right center'   => esc_html__( 'Right', 'vw-charity-ngo' ),
			'left bottom'   => esc_html__( 'Bottom Left', 'vw-charity-ngo' ),
			'center bottom'   => esc_html__( 'Bottom', 'vw-charity-ngo' ),
			'right bottom'   => esc_html__( 'Bottom Right', 'vw-charity-ngo' ),
		), 
	));

	// Footer
	$wp_customize->add_setting('vw_charity_ngo_img_footer',array(
		'default'=> 'scroll',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_img_footer',array(
		'type' => 'select',
		'label'	=> __('Footer Background Attatchment','vw-charity-ngo'),
		'choices' => array(
            'fixed' => __('fixed','vw-charity-ngo'),
            'scroll' => __('scroll','vw-charity-ngo'),
        ),
		'section'=> 'vw_charity_ngo_footer',
	));

	$wp_customize->add_setting('vw_charity_ngo_footer_widgets_heading',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_widgets_heading',array(
        'type' => 'select',
        'label' => __('Footer Widget Heading','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'choices' => array(
        	'Left' => __('Left','vw-charity-ngo'),
            'Center' => __('Center','vw-charity-ngo'),
            'Right' => __('Right','vw-charity-ngo')
        ),
	) );

	$wp_customize->add_setting('vw_charity_ngo_footer_widgets_content',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_widgets_content',array(
        'type' => 'select',
        'label' => __('Footer Widget Content','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'choices' => array(
        	'Left' => __('Left','vw-charity-ngo'),
            'Center' => __('Center','vw-charity-ngo'),
            'Right' => __('Right','vw-charity-ngo')
        ),
	) );

	// footer padding
	$wp_customize->add_setting('vw_charity_ngo_footer_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_footer_padding',array(
		'label'	=> __('Footer Top Bottom Padding','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
      'placeholder' => __( '10px', 'vw-charity-ngo' ),
    ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_footer_text', array( 
		'selector' => '.footer-2 .copyright p', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_footer_text', 
	));

	$wp_customize->add_setting( 'vw_charity_ngo_copyright_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_copyright_hide_show',array(
      'label' => esc_html__( 'Show / Hide Copyright','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_footer'
    )));

	$wp_customize->add_setting('vw_charity_ngo_copyright_background_color', array(
		'default'           => '#000',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_copyright_background_color', array(
		'label'    => __('Copyright Background Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_footer',
	)));
	
	$wp_customize->add_setting('vw_charity_ngo_footer_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control('vw_charity_ngo_footer_text',array(
		'label'	=> __('Copyright Text','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_footer',
		'setting'=> 'vw_charity_ngo_footer_text',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_copyright_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_copyright_font_size',array(
		'label'	=> __('Copyright Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_copyright_alingment',array(
        'default' => 'center',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Image_Radio_Control($wp_customize, 'vw_charity_ngo_copyright_alingment', array(
        'type' => 'select',
        'label' => __('Copyright Alignment','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'settings' => 'vw_charity_ngo_copyright_alingment',
        'choices' => array(
            'left' => esc_url(get_template_directory_uri()).'/images/copyright1.png',
            'center' => esc_url(get_template_directory_uri()).'/images/copyright2.png',
            'right' => esc_url(get_template_directory_uri()).'/images/copyright3.png'
    ))));

    $wp_customize->add_setting('vw_charity_ngo_copyright_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_copyright_padding_top_bottom',array(
		'label'	=> __('Copyright Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_hide_show_scroll',array(
    	'default' => 1,
      	'transport' => 'refresh',
      	'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_hide_show_scroll',array(
      	'label' => esc_html__( 'Show / Hide Scroll To Top','vw-charity-ngo' ),
      	'section' => 'vw_charity_ngo_footer'
    )));

    //Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_scroll_to_top_icon', array( 
		'selector' => '.scrollup i', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_scroll_to_top_icon', 
	));

    $wp_customize->add_setting('vw_charity_ngo_scroll_to_top_icon',array(
		'default'	=> 'fas fa-long-arrow-alt-up',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_scroll_to_top_icon',array(
		'label'	=> __('Add Scroll to Top Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_footer',
		'setting'	=> 'vw_charity_ngo_scroll_to_top_icon',
		'type'		=> 'icon'
	)));	

	$wp_customize->add_setting('vw_charity_ngo_scroll_to_top_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_scroll_to_top_font_size',array(
		'label'	=> __('Icon Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_scroll_to_top_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_scroll_to_top_padding',array(
		'label'	=> __('Icon Top Bottom Padding','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_scroll_to_top_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_scroll_to_top_width',array(
		'label'	=> __('Icon Width','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_scroll_to_top_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_scroll_to_top_height',array(
		'label'	=> __('Icon Height','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_scroll_to_top_border_radius', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_scroll_to_top_border_radius', array(
		'label'       => esc_html__( 'Icon Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_footer',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('vw_charity_ngo_scroll_top_alignment',array(
        'default' => 'Right',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Image_Radio_Control($wp_customize, 'vw_charity_ngo_scroll_top_alignment', array(
        'type' => 'select',
        'label' => __('Scroll To Top','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'settings' => 'vw_charity_ngo_scroll_top_alignment',
        'choices' => array(
            'Left' => esc_url(get_template_directory_uri()).'/images/layout1.png',
            'Center' => esc_url(get_template_directory_uri()).'/images/layout2.png',
            'Right' => esc_url(get_template_directory_uri()).'/images/layout3.png'
    ))));


    // footer social icon
	$wp_customize->add_setting( 'vw_charity_ngo_footer_icon',array(
		'default' => false,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
  	) );
	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_footer_icon',array(
		'label' => esc_html__( 'Show / Hide Footer Social Icon','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_footer'
  	)));

    $wp_customize->add_setting('vw_charity_ngo_align_footer_social_icon',array(
        'default' => 'center',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_align_footer_social_icon',array(
        'type' => 'select',
        'label' => __('Social Icon Alignment ','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_footer',
        'choices' => array(
            'left' => __('Left','vw-charity-ngo'),
            'right' => __('Right','vw-charity-ngo'),
            'center' => __('Center','vw-charity-ngo'),
        ),
	) );

	//Blog Post
	$wp_customize->add_panel( $VWCharityNGOParentPanel );

	$BlogPostParentPanel = new VW_Charity_NGO_WP_Customize_Panel( $wp_customize, 'blog_post_parent_panel', array(
		'title' => __( 'Blog Post Settings', 'vw-charity-ngo' ),
		'panel' => 'vw_charity_ngo_panel_id',
	));

	$wp_customize->add_panel( $BlogPostParentPanel );

	// Add example section and controls to the middle (second) panel
	$wp_customize->add_section( 'vw_charity_ngo_post_settings', array(
		'title' => __( 'Post Settings', 'vw-charity-ngo' ),
		'panel' => 'blog_post_parent_panel',
	));	

	//Blog layout
    $wp_customize->add_setting('vw_charity_ngo_blog_layout_option',array(
        'default' => 'Default',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
    ));
    $wp_customize->add_control(new VW_Charity_NGO_Image_Radio_Control($wp_customize, 'vw_charity_ngo_blog_layout_option', array(
        'type' => 'select',
        'label' => __('Blog Layouts','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_post_settings',
        'choices' => array(
            'Default' => esc_url(get_template_directory_uri()).'/images/blog-layout1.png',
            'Center' => esc_url(get_template_directory_uri()).'/images/blog-layout2.png',
            'Left' => esc_url(get_template_directory_uri()).'/images/blog-layout3.png',
    ))));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_toggle_postdate', array( 
		'selector' => '.post-main-box h2 a', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_toggle_postdate', 
	));

	// Add Settings and Controls for Layout
	$wp_customize->add_setting('vw_charity_ngo_theme_options',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'	        
	) );
	$wp_customize->add_control('vw_charity_ngo_theme_options', array(
        'type' => 'select',
        'label' => __('Post Sidebar Layout','vw-charity-ngo'),
        'description' => __('Here you can change the sidebar layout for posts. ','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_post_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-charity-ngo'),
            'Right Sidebar' => __('Right Sidebar','vw-charity-ngo'),
            'One Column' => __('One Column','vw-charity-ngo'),
            'Three Columns' => __('Three Columns','vw-charity-ngo'),
            'Four Columns' => __('Four Columns','vw-charity-ngo'),
            'Grid Layout' => __('Grid Layout','vw-charity-ngo')
        ),
	));

	$wp_customize->add_setting( 'vw_charity_ngo_toggle_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_toggle_postdate',array(
        'label' => esc_html__( 'Show / Hide Post Date','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_post_settings'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_featured_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_featured_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_post_settings'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_featured_image_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_featured_image_border_radius', array(
		'label'       => esc_html__( 'Featured Image Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_post_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'vw_charity_ngo_featured_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_featured_image_box_shadow', array(
		'label'       => esc_html__( 'Featured Image Box Shadow','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_post_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Featured Image
	$wp_customize->add_setting('vw_charity_ngo_blog_post_featured_image_dimension',array(
       'default' => 'default',
       'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
  	$wp_customize->add_control('vw_charity_ngo_blog_post_featured_image_dimension',array(
		'type' => 'select',
		'label'	=> __('Blog Post Featured Image Dimension','vw-charity-ngo'),
		'section'	=> 'vw_charity_ngo_post_settings',
		'choices' => array(
		'default' => __('Default','vw-charity-ngo'),
		'custom' => __('Custom Image Size','vw-charity-ngo'),
      ),
  	));

	$wp_customize->add_setting('vw_charity_ngo_blog_post_featured_image_custom_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
		));
	$wp_customize->add_control('vw_charity_ngo_blog_post_featured_image_custom_width',array(
		'label'	=> __('Featured Image Custom Width','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
    	'placeholder' => __( '10px', 'vw-charity-ngo' ),),
		'section'=> 'vw_charity_ngo_post_settings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_blog_post_featured_image_dimension'
		));

	$wp_customize->add_setting('vw_charity_ngo_blog_post_featured_image_custom_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_blog_post_featured_image_custom_height',array(
		'label'	=> __('Featured Image Custom Height','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
    	'placeholder' => __( '10px', 'vw-charity-ngo' ),),
		'section'=> 'vw_charity_ngo_post_settings',
		'type'=> 'text',
		'active_callback' => 'vw_charity_ngo_blog_post_featured_image_dimension'
	));

    $wp_customize->add_setting( 'vw_charity_ngo_excerpt_number', array(
		'default'              => 30,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_excerpt_number', array(
		'label'       => esc_html__( 'Excerpt length','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_post_settings',
		'type'        => 'range',
		'settings'    => 'vw_charity_ngo_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('vw_charity_ngo_meta_field_separator',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','vw-charity-ngo'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_post_settings',
		'type'=> 'text'
	));

    $wp_customize->add_setting('vw_charity_ngo_blog_page_posts_settings',array(
        'default' => 'Into Blocks',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_blog_page_posts_settings',array(
        'type' => 'select',
        'label' => __('Display Blog Posts','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_post_settings',
        'choices' => array(
        	'Into Blocks' => __('Into Blocks','vw-charity-ngo'),
            'Without Blocks' => __('Without Blocks','vw-charity-ngo')
        ),
	) );

    $wp_customize->add_setting('vw_charity_ngo_excerpt_settings',array(
        'default' => 'Excerpt',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_excerpt_settings',array(
        'type' => 'select',
        'label' => __('Post Content','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_post_settings',
        'choices' => array(
        	'Content' => __('Content','vw-charity-ngo'),
            'Excerpt' => __('Excerpt','vw-charity-ngo'),
            'No Content' => __('No Content','vw-charity-ngo')
        ),
	) );

	$wp_customize->add_setting('vw_charity_ngo_excerpt_suffix',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_excerpt_suffix',array(
		'label'	=> __('Add Excerpt Suffix','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '[...]', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_post_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_blog_pagination_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_blog_pagination_hide_show',array(
      'label' => esc_html__( 'Show / Hide Blog Pagination','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_post_settings'
    )));

	$wp_customize->add_setting( 'vw_charity_ngo_blog_pagination_type', array(
        'default'			=> 'blog-page-numbers',
        'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
    ));
    $wp_customize->add_control( 'vw_charity_ngo_blog_pagination_type', array(
        'section' => 'vw_charity_ngo_post_settings',
        'type' => 'select',
        'label' => __( 'Blog Pagination', 'vw-charity-ngo' ),
        'choices'		=> array(
            'blog-page-numbers'  => __( 'Numeric', 'vw-charity-ngo' ),
            'next-prev' => __( 'Older Posts/Newer Posts', 'vw-charity-ngo' ),
    )));

    // Button Settings
	$wp_customize->add_section( 'vw_charity_ngo_button_settings', array(
		'title' => __( 'Button Settings', 'vw-charity-ngo' ),
		'panel' => 'blog_post_parent_panel',
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_button_text', array( 
		'selector' => '.post-main-box .content-bttn a', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_button_text', 
	));

    $wp_customize->add_setting('vw_charity_ngo_button_text',array(
		'default'=> esc_html__( 'Read More', 'vw-charity-ngo' ),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_text',array(
		'label'	=> __('Add Button Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Read More', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_button_settings',
		'type'=> 'text'
	));

	// font size button
	$wp_customize->add_setting('vw_charity_ngo_button_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_font_size',array(
		'label'	=> __('Button Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
      	'placeholder' => __( '10px', 'vw-charity-ngo' ),
    ),
    	'type'        => 'text',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'vw_charity_ngo_button_settings',
	));

	$wp_customize->add_setting( 'vw_charity_ngo_button_border_radius', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_button_border_radius', array(
		'label'       => esc_html__( 'Button Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_button_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('vw_charity_ngo_button_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_padding_top_bottom',array(
		'label'	=> __('Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_button_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_button_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_padding_left_right',array(
		'label'	=> __('Padding Left Right','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_button_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_button_letter_spacing',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_button_letter_spacing',array(
		'label'	=> __('Button Letter Spacing','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
      	'placeholder' => __( '10px', 'vw-charity-ngo' ),
    ),
    	'type'        => 'text',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'vw_charity_ngo_button_settings',
	));

	// text trasform
	$wp_customize->add_setting('vw_charity_ngo_button_text_transform',array(
		'default'=> 'Uppercase',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_button_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Button Text Transform','vw-charity-ngo'),
		'choices' => array(
            'Uppercase' => __('Uppercase','vw-charity-ngo'),
            'Capitalize' => __('Capitalize','vw-charity-ngo'),
            'Lowercase' => __('Lowercase','vw-charity-ngo'),
        ),
		'section'=> 'vw_charity_ngo_button_settings',
	));

	// Related Post Settings
	$wp_customize->add_section( 'vw_charity_ngo_related_posts_settings', array(
		'title' => __( 'Related Posts Settings', 'vw-charity-ngo' ),
		'panel' => 'blog_post_parent_panel',
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('vw_charity_ngo_related_post_title', array( 
		'selector' => '.related-post h3', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_related_post_title', 
	));

    $wp_customize->add_setting( 'vw_charity_ngo_related_post',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_post',array(
		'label' => esc_html__( 'Show / Hide Related Post','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_charity_ngo_related_post_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_related_post_title',array(
		'label'	=> __('Add Related Post Title','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Related Post', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_related_posts_settings',
		'type'=> 'text'
	));

   	$wp_customize->add_setting('vw_charity_ngo_related_posts_count',array(
		'default'=> '3',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_float'
	));
	$wp_customize->add_control('vw_charity_ngo_related_posts_count',array(
		'label'	=> __('Add Related Post Count','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '3', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_related_posts_settings',
		'type'=> 'number'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_related_posts_excerpt_number', array(
		'default'              => 20,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_related_posts_excerpt_number', array(
		'label'       => esc_html__( 'Related Posts Excerpt length','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_related_posts_settings',
		'type'        => 'range',
		'settings'    => 'vw_charity_ngo_related_posts_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'vw_charity_ngo_related_toggle_postdate',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
  	));
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_toggle_postdate',array(
	    'label' => esc_html__( 'Show / Hide Post Date','vw-charity-ngo' ),
	    'section' => 'vw_charity_ngo_related_posts_settings'
  	)));

  	$wp_customize->add_setting('vw_charity_ngo_related_postdate_icon',array(
	    'default' => 'fas fa-calendar-alt',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
  	$wp_customize,'vw_charity_ngo_related_postdate_icon',array(
	    'label' => __('Add Post Date Icon','vw-charity-ngo'),
	    'transport' => 'refresh',
	    'section' => 'vw_charity_ngo_related_posts_settings',
	    'setting' => 'vw_charity_ngo_related_postdate_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'vw_charity_ngo_related_toggle_author',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
  	));
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_toggle_author',array(
		'label' => esc_html__( 'Show / Hide Author','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_related_posts_settings'
  	)));

  	$wp_customize->add_setting('vw_charity_ngo_related_author_icon',array(
	    'default' => 'fas fa-user',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
  	$wp_customize,'vw_charity_ngo_related_author_icon',array(
	    'label' => __('Add Author Icon','vw-charity-ngo'),
	    'transport' => 'refresh',
	    'section' => 'vw_charity_ngo_related_posts_settings',
	    'setting' => 'vw_charity_ngo_related_author_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'vw_charity_ngo_related_toggle_comments',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
  	) );
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_toggle_comments',array(
		'label' => esc_html__( 'Show / Hide Comments','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_related_posts_settings'
  	)));

  	$wp_customize->add_setting('vw_charity_ngo_related_comments_icon',array(
	    'default' => 'fa fa-comments',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
  	$wp_customize,'vw_charity_ngo_related_comments_icon',array(
	    'label' => __('Add Comments Icon','vw-charity-ngo'),
	    'transport' => 'refresh',
	    'section' => 'vw_charity_ngo_related_posts_settings',
	    'setting' => 'vw_charity_ngo_related_comments_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'vw_charity_ngo_related_toggle_time',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
  	) );
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_toggle_time',array(
		'label' => esc_html__( 'Show / Hide Time','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_related_posts_settings'
  	)));

  	$wp_customize->add_setting('vw_charity_ngo_related_time_icon',array(
	    'default' => 'fas fa-clock',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
  	$wp_customize,'vw_charity_ngo_related_time_icon',array(
	    'label' => __('Add Time Icon','vw-charity-ngo'),
	    'transport' => 'refresh',
	    'section' => 'vw_charity_ngo_related_posts_settings',
	    'setting' => 'vw_charity_ngo_related_time_icon',
	    'type'    => 'icon'
  	)));

  	$wp_customize->add_setting('vw_charity_ngo_related_post_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_related_post_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','vw-charity-ngo'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_related_posts_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_related_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	));
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_related_posts_settings'
  	)));

  	$wp_customize->add_setting( 'vw_charity_ngo_related_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_related_image_box_shadow', array(
		'label'       => esc_html__( 'Related post Image Box Shadow','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_related_posts_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

  	$wp_customize->add_setting('vw_charity_ngo_related_button_text',array(
		'default'=> esc_html__('Read More','vw-charity-ngo'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_related_button_text',array(
		'label'	=> esc_html__('Add Button Text','vw-charity-ngo'),
		'input_attrs' => array(
      'placeholder' => esc_html__( 'Read More', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_related_posts_settings',
		'type'=> 'text'
	));

	// Single Posts Settings
	$wp_customize->add_section( 'vw_charity_ngo_single_blog_settings', array(
		'title' => __( 'Single Post Settings', 'vw-charity-ngo' ),
		'panel' => 'blog_post_parent_panel',
	));

  	$wp_customize->add_setting('vw_charity_ngo_single_postdate_icon',array(
		'default'	=> 'fas fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_single_postdate_icon',array(
		'label'	=> __('Add Post Date Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_single_blog_settings',
		'setting'	=> 'vw_charity_ngo_single_postdate_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'vw_charity_ngo_single_postdate',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	) );
	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_postdate',array(
	    'label' => esc_html__( 'Show / Hide Date','vw-charity-ngo' ),
	   'section' => 'vw_charity_ngo_single_blog_settings'
	)));

	$wp_customize->add_setting('vw_charity_ngo_single_author_icon',array(
		'default'	=> 'far fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_single_author_icon',array(
		'label'	=> __('Add Author Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_single_blog_settings',
		'setting'	=> 'vw_charity_ngo_single_author_icon',
		'type'		=> 'icon'
	)));

    $wp_customize->add_setting( 'vw_charity_ngo_single_author',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	) );
	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_author',array(
	    'label' => esc_html__( 'Show / Hide Author','vw-charity-ngo' ),
	    'section' => 'vw_charity_ngo_single_blog_settings'
	)));

   	$wp_customize->add_setting('vw_charity_ngo_single_comments_icon',array(
		'default'	=> 'far fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_single_comments_icon',array(
		'label'	=> __('Add Comments Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_single_blog_settings',
		'setting'	=> 'vw_charity_ngo_single_comments_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'vw_charity_ngo_single_comments',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	) );
	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_comments',array(
	    'label' => esc_html__( 'Show / Hide Comments','vw-charity-ngo' ),
	    'section' => 'vw_charity_ngo_single_blog_settings'
	)));

  	$wp_customize->add_setting('vw_charity_ngo_single_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_single_time_icon',array(
		'label'	=> __('Add Time Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_single_blog_settings',
		'setting'	=> 'vw_charity_ngo_single_time_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'vw_charity_ngo_single_time',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	) );
	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_time',array(
	    'label' => esc_html__( 'Show / Hide Time','vw-charity-ngo' ),
	    'section' => 'vw_charity_ngo_single_blog_settings'
	)));

	$wp_customize->add_setting( 'vw_charity_ngo_single_post_breadcrumb',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_post_breadcrumb',array(
		'label' => esc_html__( 'Show / Hide Breadcrumb','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_single_blog_settings'
    )));

    // Single Posts Category
  	$wp_customize->add_setting( 'vw_charity_ngo_single_post_category',array(
		'default' => true,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_post_category',array(
		'label' => esc_html__( 'Show / Hide Category','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_single_blog_settings'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_singlepost_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_singlepost_image_box_shadow', array(
		'label'       => esc_html__( 'Single post Image Box Shadow','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_single_blog_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('vw_charity_ngo_single_post_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_single_post_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','vw-charity-ngo'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	 $wp_customize->add_setting( 'vw_charity_ngo_toggle_tags',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_toggle_tags', array(
		'label' => esc_html__( 'Show / Hide Tags','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_single_blog_settings'
    )));

	$wp_customize->add_setting( 'vw_charity_ngo_single_blog_post_navigation_show_hide',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_blog_post_navigation_show_hide', array(
		'label' => esc_html__( 'Show / Hide Post Navigation','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_single_blog_settings'
    )));

	//navigation text
	$wp_customize->add_setting('vw_charity_ngo_single_blog_prev_navigation_text',array(
		'default'=> 'PREVIOUS',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_single_blog_prev_navigation_text',array(
		'label'	=> __('Post Navigation Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'PREVIOUS', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_single_blog_next_navigation_text',array(
		'default'=> 'NEXT',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_single_blog_next_navigation_text',array(
		'label'	=> __('Post Navigation Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'NEXT', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_single_blog_comment_title',array(
		'default'=> 'Leave a Reply',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_single_blog_comment_title',array(
		'label'	=> __('Add Comment Title','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Leave a Reply', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_single_blog_comment_button_text',array(
		'default'=> 'Post Comment',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_single_blog_comment_button_text',array(
		'label'	=> __('Add Comment Button Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Post Comment', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_single_blog_comment_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_single_blog_comment_width',array(
		'label'	=> __('Comment Form Width','vw-charity-ngo'),
		'description'	=> __('Enter a value in %. Example:50%','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '100%', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_single_blog_settings',
		'type'=> 'text'
	));

	// Grid layout setting
	$wp_customize->add_section( 'vw_charity_ngo_grid_layout_settings', array(
		'title' => __( 'Grid Layout Settings', 'vw-charity-ngo' ),
		'panel' => 'blog_post_parent_panel',
	));

  	$wp_customize->add_setting('vw_charity_ngo_grid_postdate_icon',array(
		'default'	=> 'fas fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_grid_postdate_icon',array(
		'label'	=> __('Add Post Date Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_grid_layout_settings',
		'setting'	=> 'vw_charity_ngo_grid_postdate_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'vw_charity_ngo_grid_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_grid_postdate',array(
        'label' => esc_html__( 'Show / Hide Post Date','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_grid_layout_settings'
    )));

	$wp_customize->add_setting('vw_charity_ngo_grid_author_icon',array(
		'default'	=> 'far fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_grid_author_icon',array(
		'label'	=> __('Add Author Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_grid_layout_settings',
		'setting'	=> 'vw_charity_ngo_grid_author_icon',
		'type'		=> 'icon'
	)));

    $wp_customize->add_setting( 'vw_charity_ngo_grid_author',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_grid_author',array(
		'label' => esc_html__( 'Show / Hide Author','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_grid_layout_settings'
    )));

   	$wp_customize->add_setting('vw_charity_ngo_grid_comments_icon',array(
		'default'	=> 'far fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_grid_comments_icon',array(
		'label'	=> __('Add Comments Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_grid_layout_settings',
		'setting'	=> 'vw_charity_ngo_grid_comments_icon',
		'type'		=> 'icon'
	)));

    $wp_customize->add_setting( 'vw_charity_ngo_grid_comments',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_grid_comments',array(
		'label' => esc_html__( 'Show / Hide Comments','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_grid_layout_settings'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_grid_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
	));
  	$wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_grid_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_grid_layout_settings'
  	)));

 	$wp_customize->add_setting('vw_charity_ngo_grid_post_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_grid_post_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','vw-charity-ngo'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-charity-ngo'),
		'section'=> 'vw_charity_ngo_grid_layout_settings',
		'type'=> 'text'
	));  

  	$wp_customize->add_setting('vw_charity_ngo_display_grid_posts_settings',array(
	    'default' => 'Into Blocks',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_display_grid_posts_settings',array(
	    'type' => 'select',
	    'label' => __('Display Grid Posts','vw-charity-ngo'),
	    'section' => 'vw_charity_ngo_grid_layout_settings',
	    'choices' => array(
	    	'Into Blocks' => __('Into Blocks','vw-charity-ngo'),
	      'Without Blocks' => __('Without Blocks','vw-charity-ngo')
	      ),
	) );

		$wp_customize->add_setting('vw_charity_ngo_grid_button_text',array(
		'default'=> esc_html__('Read More','vw-charity-ngo'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_grid_button_text',array(
		'label'	=> esc_html__('Add Button Text','vw-charity-ngo'),
		'input_attrs' => array(
      'placeholder' => esc_html__( 'Read More', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_grid_layout_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_grid_excerpt_suffix',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_grid_excerpt_suffix',array(
		'label'	=> __('Add Excerpt Suffix','vw-charity-ngo'),
		'input_attrs' => array(
        'placeholder' => __( '[...]', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_grid_layout_settings',
		'type'=> 'text'
	));

  $wp_customize->add_setting('vw_charity_ngo_grid_excerpt_settings',array(
    'default' => 'Excerpt',
    'transport' => 'refresh',
    'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_grid_excerpt_settings',array(
    'type' => 'select',
    'label' => esc_html__('Grid Post Content','vw-charity-ngo'),
    'section' => 'vw_charity_ngo_grid_layout_settings',
    'choices' => array(
    	'Content' => esc_html__('Content','vw-charity-ngo'),
      'Excerpt' => esc_html__('Excerpt','vw-charity-ngo'),
      'No Content' => esc_html__('No Content','vw-charity-ngo')
    ),
	) );

  	$wp_customize->add_setting( 'vw_charity_ngo_grid_featured_image_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_grid_featured_image_border_radius', array(
		'label'       => esc_html__( 'Grid Featured Image Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_grid_layout_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'vw_charity_ngo_grid_featured_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_grid_featured_image_box_shadow', array(
		'label'       => esc_html__( 'Grid Featured Image Box Shadow','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_grid_layout_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );


   // other settings
	$OtherParentPanel = new VW_Charity_NGO_WP_Customize_Panel( $wp_customize, 'vw_charity_ngo_other_panel_id', array(
		'title' => __( 'Others Settings', 'vw-charity-ngo' ),
		'panel' => 'vw_charity_ngo_panel_id',
	));

	$wp_customize->add_panel( $OtherParentPanel );

	$wp_customize->add_section( 'vw_charity_ngo_left_right', array(
    	'title'      => esc_html__( 'General Settings', 'vw-charity-ngo' ),
		'priority'   => 30,
		'panel' => 'vw_charity_ngo_other_panel_id'
	) );

	$wp_customize->add_setting('vw_charity_ngo_width_option',array(
        'default' => 'Full Width',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control(new VW_Charity_NGO_Image_Radio_Control($wp_customize, 'vw_charity_ngo_width_option', array(
        'type' => 'select',
        'label' => __('Width Layouts','vw-charity-ngo'),
        'description' => __('Here you can change the width layout of Website.','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_left_right',
        'choices' => array(
            'Full Width' => esc_url(get_template_directory_uri()).'/images/full-width.png',
            'Wide Width' => esc_url(get_template_directory_uri()).'/images/wide-width.png',
            'Boxed' => esc_url(get_template_directory_uri()).'/images/boxed-width.png',
    ))));

	$wp_customize->add_setting('vw_charity_ngo_page_layout',array(
        'default' => 'One Column',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_page_layout',array(
        'type' => 'select',
        'label' => __('Page Sidebar Layout','vw-charity-ngo'),
        'description' => __('Here you can change the sidebar layout for pages. ','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_left_right',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-charity-ngo'),
            'Right Sidebar' => __('Right Sidebar','vw-charity-ngo'),
            'One Column' => __('One Column','vw-charity-ngo')
        ),
	) );

	$wp_customize->add_setting( 'vw_charity_ngo_single_page_breadcrumb',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_single_page_breadcrumb',array(
		'label' => esc_html__( 'Show / Hide Page Breadcrumb','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_left_right'
    )));

	//Wow Animation
	$wp_customize->add_setting( 'vw_charity_ngo_animation',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_animation',array(
        'label' => esc_html__( 'Show / Hide Animation ','vw-charity-ngo' ),
        'description' => __('Here you can disable overall site animation effect','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_left_right'
    )));

    $wp_customize->add_setting('vw_charity_ngo_reset_all_settings',array(
      'sanitize_callback'	=> 'sanitize_text_field',
   	));
   	$wp_customize->add_control(new VW_Charity_NGO_Reset_Custom_Control($wp_customize, 'vw_charity_ngo_reset_all_settings',array(
      'type' => 'reset_control',
      'label' => __('Reset All Settings', 'vw-charity-ngo'),
      'description' => 'vw_charity_ngo_reset_all_settings',
      'section' => 'vw_charity_ngo_left_right'
   	)));

	//Pre-Loader
	$wp_customize->add_setting( 'vw_charity_ngo_loader_enable',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_loader_enable',array(
        'label' => esc_html__( 'Show / Hide Pre-Loader','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_left_right'
    )));

	$wp_customize->add_setting('vw_charity_ngo_preloader_bg_color', array(
		'default'           => '#f75e61',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_preloader_bg_color', array(
		'label'    => __('Pre-Loader Background Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_left_right',
	)));

	$wp_customize->add_setting('vw_charity_ngo_preloader_border_color', array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_preloader_border_color', array(
		'label'    => __('Pre-Loader Border Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_left_right',
	)));

	$wp_customize->add_setting('vw_charity_ngo_preloader_bg_img',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'vw_charity_ngo_preloader_bg_img',array(
        'label' => __('Preloader Background Image','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_left_right'
	)));

	
	$wp_customize->add_setting('vw_charity_ngo_bradcrumbs_alignment',array(
        'default' => 'Left',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_bradcrumbs_alignment',array(
        'type' => 'select',
        'label' => __('Breadcrumbs Alignment','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_left_right',
        'choices' => array(
            'Left' => __('Left','vw-charity-ngo'),
            'Right' => __('Right','vw-charity-ngo'),
            'Center' => __('Center','vw-charity-ngo'),
        ),
	) );

    //404 Page Setting
	$wp_customize->add_section('vw_charity_ngo_404_page',array(
		'title'	=> __('404 Page Settings','vw-charity-ngo'),
		'panel' => 'vw_charity_ngo_other_panel_id',
	));	

	$wp_customize->add_setting('vw_charity_ngo_404_page_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_404_page_title',array(
		'label'	=> __('Add Title','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '404 Not Found', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_404_page_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_404_page_content',array(
		'label'	=> __('Add Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Looks like you have taken a wrong turn, Dont worry, it happens to the best of us.', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_404_page_button_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_404_page_button_text',array(
		'label'	=> __('Add Button Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Return to the home page', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_404_page',
		'type'=> 'text'
	));

	//No Result Page Setting
	$wp_customize->add_section('vw_charity_ngo_no_results_page',array(
		'title'	=> __('No Results Page Settings','vw-charity-ngo'),
		'panel' => 'vw_charity_ngo_other_panel_id',
	));	

	$wp_customize->add_setting('vw_charity_ngo_no_results_page_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_no_results_page_title',array(
		'label'	=> __('Add Title','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Nothing Found', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_no_results_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_no_results_page_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_charity_ngo_no_results_page_content',array(
		'label'	=> __('Add Text','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_no_results_page',
		'type'=> 'text'
	));

	//Social Icon Setting
	$wp_customize->add_section('vw_charity_ngo_social_icon_settings',array(
		'title'	=> __('Social Icons Settings','vw-charity-ngo'),
		'panel' => 'vw_charity_ngo_other_panel_id',
	));	

	$wp_customize->add_setting('vw_charity_ngo_social_icon_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icon_font_size',array(
		'label'	=> __('Icon Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_social_icon_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icon_padding',array(
		'label'	=> __('Icon Padding','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_social_icon_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icon_width',array(
		'label'	=> __('Icon Width','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_social_icon_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_social_icon_height',array(
		'label'	=> __('Icon Height','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_social_icon_border_radius', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_social_icon_border_radius', array(
		'label'       => esc_html__( 'Icon Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_social_icon_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Responsive Media Settings
	$wp_customize->add_section('vw_charity_ngo_responsive_media',array(
		'title'	=> __('Responsive Media','vw-charity-ngo'),
		'panel' => 'vw_charity_ngo_other_panel_id',
	));

	$wp_customize->add_setting( 'vw_charity_ngo_resp_topbar_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_resp_topbar_hide_show',array(
      'label' => esc_html__( 'Show / Hide Topbar','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_stickyheader_hide_show',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_stickyheader_hide_show',array(
      'label' => esc_html__( 'Sticky Header','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_resp_slider_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_resp_slider_hide_show',array(
      'label' => esc_html__( 'Show / Hide Slider','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_sidebar_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_sidebar_hide_show',array(
      'label' => esc_html__( 'Show / Hide Sidebar','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_responsive_preloader_hide',array(
        'default' => false,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_responsive_preloader_hide',array(
        'label' => esc_html__( 'Show / Hide Preloader','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_charity_ngo_resp_scroll_top_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_resp_scroll_top_hide_show',array(
      'label' => esc_html__( 'Show / Hide Scroll To Top','vw-charity-ngo' ),
      'section' => 'vw_charity_ngo_responsive_media'
    )));

    $wp_customize->add_setting('vw_charity_ngo_resp_menu_toggle_btn_bg_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_charity_ngo_resp_menu_toggle_btn_bg_color', array(
		'label'    => __('Toggle Button Bg Color', 'vw-charity-ngo'),
		'section'  => 'vw_charity_ngo_responsive_media',
	)));

    $wp_customize->add_setting('vw_charity_ngo_res_menu_open_icon',array(
		'default'	=> 'fas fa-bars',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_res_menu_open_icon',array(
		'label'	=> __('Add Open Menu Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_responsive_media',
		'setting'	=> 'vw_charity_ngo_res_menu_open_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('vw_charity_ngo_res_menu_close_icon',array(
		'default'	=> 'fas fa-times',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Charity_NGO_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_charity_ngo_res_menu_close_icon',array(
		'label'	=> __('Add Close Menu Icon','vw-charity-ngo'),
		'transport' => 'refresh',
		'section'	=> 'vw_charity_ngo_responsive_media',
		'setting'	=> 'vw_charity_ngo_res_menu_close_icon',
		'type'		=> 'icon'
	)));


    //Woocommerce settings
	$wp_customize->add_section('vw_charity_ngo_woocommerce_section', array(
		'title'    => __('WooCommerce Layout', 'vw-charity-ngo'),
		'priority' => null,
		'panel'    => 'woocommerce',
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'vw_charity_ngo_woocommerce_shop_page_sidebar', array( 'selector' => '.post-type-archive-product .sidebar', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_woocommerce_shop_page_sidebar', ) );

    //Woocommerce Shop Page Sidebar
	$wp_customize->add_setting( 'vw_charity_ngo_woocommerce_shop_page_sidebar',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_woocommerce_shop_page_sidebar',array(
		'label' => esc_html__( 'Show / Hide Shop Page Sidebar','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_woocommerce_section'
    )));

    $wp_customize->add_setting('vw_charity_ngo_shop_page_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_shop_page_layout',array(
        'type' => 'select',
        'label' => __('Shop Page Sidebar Layout','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-charity-ngo'),
            'Right Sidebar' => __('Right Sidebar','vw-charity-ngo'),
        ),
	) );

     //Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'vw_charity_ngo_woocommerce_single_product_page_sidebar', array( 'selector' => '.single-product .sidebar', 
		'render_callback' => 'vw_charity_ngo_customize_partial_vw_charity_ngo_woocommerce_single_product_page_sidebar', ) );

    //Woocommerce Single Product page Sidebar
	$wp_customize->add_setting( 'vw_charity_ngo_woocommerce_single_product_page_sidebar',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_woocommerce_single_product_page_sidebar',array(
		'label' => esc_html__( 'Show / Hide Single Product Sidebar','vw-charity-ngo' ),
		'section' => 'vw_charity_ngo_woocommerce_section'
    )));

    $wp_customize->add_setting('vw_charity_ngo_single_product_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_single_product_layout',array(
        'type' => 'select',
        'label' => __('Single Product Sidebar Layout','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-charity-ngo'),
            'Right Sidebar' => __('Right Sidebar','vw-charity-ngo'),
        ),
	) );

     //Products per page
    $wp_customize->add_setting('vw_charity_ngo_products_per_page',array(
		'default'=> '9',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_float'
	));
	$wp_customize->add_control('vw_charity_ngo_products_per_page',array(
		'label'	=> __('Products Per Page','vw-charity-ngo'),
		'description' => __('Display on shop page','vw-charity-ngo'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'number',
	));

    //Products per row
    $wp_customize->add_setting('vw_charity_ngo_products_per_row',array(
		'default'=> '3',
		'sanitize_callback'	=> 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_products_per_row',array(
		'label'	=> __('Products Per Row','vw-charity-ngo'),
		'description' => __('Display on shop page','vw-charity-ngo'),
		'choices' => array(
            '2' => '2',
			'3' => '3',
			'4' => '4',
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'select',
	));

	//Products padding
	$wp_customize->add_setting('vw_charity_ngo_products_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_products_padding_top_bottom',array(
		'label'	=> __('Products Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_products_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_products_padding_left_right',array(
		'label'	=> __('Products Padding Left Right','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	//Products box shadow
	$wp_customize->add_setting( 'vw_charity_ngo_products_box_shadow', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_products_box_shadow', array(
		'label'       => esc_html__( 'Products Box Shadow','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Products border radius
    $wp_customize->add_setting( 'vw_charity_ngo_products_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_products_border_radius', array(
		'label'       => esc_html__( 'Products Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('vw_charity_ngo_products_btn_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_products_btn_padding_top_bottom',array(
		'label'	=> __('Products Button Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_products_btn_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_products_btn_padding_left_right',array(
		'label'	=> __('Products Button Padding Left Right','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_products_button_border_radius', array(
		'default'           => 0,
		'transport' 	    => 'refresh',
		'sanitize_callback' => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_products_button_border_radius', array(
		'label'       => esc_html__( 'Products Button Border Radius','vw-charity-ngo' ),
		'section'    => 'vw_charity_ngo_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step' => 1,
			'min'  => 1,
			'max'  => 50,
		),
	) );

	//Products Sale Badge
	$wp_customize->add_setting('vw_charity_ngo_woocommerce_sale_position',array(
        'default' => 'right',
        'sanitize_callback' => 'vw_charity_ngo_sanitize_choices'
	));
	$wp_customize->add_control('vw_charity_ngo_woocommerce_sale_position',array(
        'type' => 'select',
        'label' => __('Sale Badge Position','vw-charity-ngo'),
        'section' => 'vw_charity_ngo_woocommerce_section',
        'choices' => array(
            'left' => __('Left','vw-charity-ngo'),
            'right' => __('Right','vw-charity-ngo'),
        ),
	) );

	$wp_customize->add_setting('vw_charity_ngo_woocommerce_sale_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_woocommerce_sale_font_size',array(
		'label'	=> __('Sale Font Size','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_woocommerce_sale_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_woocommerce_sale_padding_top_bottom',array(
		'label'	=> __('Sale Padding Top Bottom','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_charity_ngo_woocommerce_sale_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_charity_ngo_woocommerce_sale_padding_left_right',array(
		'label'	=> __('Sale Padding Left Right','vw-charity-ngo'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-charity-ngo'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-charity-ngo' ),
        ),
		'section'=> 'vw_charity_ngo_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_charity_ngo_woocommerce_sale_border_radius', array(
		'default'              => '100',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_charity_ngo_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_charity_ngo_woocommerce_sale_border_radius', array(
		'label'       => esc_html__( 'Sale Border Radius','vw-charity-ngo' ),
		'section'     => 'vw_charity_ngo_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

  	// Related Product
    $wp_customize->add_setting( 'vw_charity_ngo_related_product_show_hide',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_charity_ngo_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Charity_NGO_Toggle_Switch_Custom_Control( $wp_customize, 'vw_charity_ngo_related_product_show_hide',array(
        'label' => esc_html__( 'Show / Hide Related product','vw-charity-ngo' ),
        'section' => 'vw_charity_ngo_woocommerce_section'
    )));

    // Has to be at the top
	$wp_customize->register_panel_type( 'VW_Charity_NGO_WP_Customize_Panel' );
	$wp_customize->register_section_type( 'VW_Charity_NGO_WP_Customize_Section' );
}

add_action( 'customize_register', 'vw_charity_ngo_customize_register' );

load_template( trailingslashit( get_template_directory() ) . '/inc/logo/logo-resizer.php' );

if ( class_exists( 'WP_Customize_Panel' ) ) {
  	class VW_Charity_NGO_WP_Customize_Panel extends WP_Customize_Panel {
	    public $panel;
	    public $type = 'vw_charity_ngo_panel';
	    public function json() {

	      $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'type', 'panel', ) );
	      $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
	      $array['content'] = $this->get_content();
	      $array['active'] = $this->active();
	      $array['instanceNumber'] = $this->instance_number;
	      return $array;
    	}
 	}
}

if ( class_exists( 'WP_Customize_Section' ) ) {
  	class VW_Charity_NGO_WP_Customize_Section extends WP_Customize_Section {
	    public $section;
	    public $type = 'vw_charity_ngo_section';
	    public function json() {

	      $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'panel', 'type', 'description_hidden', 'section', ) );
	      $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
	      $array['content'] = $this->get_content();
	      $array['active'] = $this->active();
	      $array['instanceNumber'] = $this->instance_number;

	      if ( $this->panel ) {
	        $array['customizeAction'] = sprintf( 'Customizing &#9656; %s', esc_html( $this->manager->get_panel( $this->panel )->title ) );
	      } else {
	        $array['customizeAction'] = 'Customizing';
	      }
	      return $array;
    	}
  	}
}

// Enqueue our scripts and styles
function vw_charity_ngo_customize_controls_scripts() {
  wp_enqueue_script( 'customizer-controls', get_theme_file_uri( '/js/customizer-controls.js' ), array(), '1.0', true );
}
add_action( 'customize_controls_enqueue_scripts', 'vw_charity_ngo_customize_controls_scripts' );

/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class VW_Charity_Ngo_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	 */
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'VW_Charity_NGO_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section( new VW_Charity_NGO_Customize_Section_Pro($manager,'vw_charity_ngo_upgrade_pro_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'VW Charity NGO Pro', 'vw-charity-ngo' ),
			'pro_text' => esc_html__( 'Upgrade Pro', 'vw-charity-ngo' ),
			'pro_url'  => esc_url('https://www.vwthemes.com/products/premium-charity-wordpress-theme'),
		)));

		$manager->add_section(new VW_Charity_NGO_Customize_Section_Pro($manager,'vw_charity_ngo_get_started_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'Documentation', 'vw-charity-ngo' ),
			'pro_text' => esc_html__( 'Docs', 'vw-charity-ngo' ),
			'pro_url'  => esc_url('https://preview.vwthemesdemo.com/docs/free-vw-charity-ngo/'),
		)));

		$manager->add_section(new VW_Charity_NGO_Customize_Section_Pro($manager,'vw_charity_ngo_get_bundle_link',array(
			'priority'   => 1,
			'title'    => esc_html__( '250+ Themes Bundle at $99', 'vw-charity-ngo' ),
			'pro_text' => esc_html__( 'Get Bundle', 'vw-charity-ngo' ),
			'pro_url'  => esc_url('https://www.vwthemes.com/products/wp-theme-bundle')
		)));
	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'vw-charity-ngo-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/js/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'vw-charity-ngo-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/css/customize-controls.css' );

		wp_localize_script(
		'vw-charity-ngo-customize-controls',
		'vw_charity_ngo_customizer_params',
		array(
			'ajaxurl' =>	admin_url( 'admin-ajax.php' )
		));
	}
}

// Doing this customizer thang!
VW_Charity_Ngo_Customize::get_instance();
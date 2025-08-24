<?php 
/**
 * @package 	WordPress
 * @subpackage 	Pet Rescue
 * @version 	1.3.1
 * 
 * Admin Panel Appearance
 * Created by CMSMasters
 * 
 */


function cmsms_options_style_tabs() {
	$cmsms_option = cmsms_get_global_options();
	
	$tabs = array();
	
	$tabs['logo'] = esc_attr__('Logo', 'pet-rescue');
	
	if ($cmsms_option[CMSMS_SHORTNAME . '_theme_layout'] === 'boxed') {
		$tabs['bg'] = esc_attr__('Background', 'pet-rescue');
	}
	
	$tabs['header'] = esc_attr__('Header', 'pet-rescue');
	$tabs['content'] = esc_attr__('Content', 'pet-rescue');
	$tabs['footer'] = esc_attr__('Footer', 'pet-rescue');
	$tabs['icon'] = esc_attr__('Social Icons', 'pet-rescue');
	
	return $tabs;
}


function cmsms_options_style_sections() {
	$tab = cmsms_get_the_tab();
	
	switch ($tab) {
	case 'logo':
		$sections = array();
		
		$sections['logo_section'] = esc_attr__('Logo Options', 'pet-rescue');
		
		break;
	case 'bg':
		$sections = array();
		
		$sections['bg_section'] = esc_attr__('Background Options', 'pet-rescue');
		
		break;
	case 'header':
		$sections = array();
		
		$sections['header_section'] = esc_attr__('Header Options', 'pet-rescue');
		
		break;
	case 'content':
		$sections = array();
		
		$sections['content_section'] = esc_attr__('Content Options', 'pet-rescue');
		
		break;
	case 'footer':
		$sections = array();
		
		$sections['footer_section'] = esc_attr__('Footer Options', 'pet-rescue');
		
		break;
	case 'icon':
		$sections = array();
		
		$sections['icon_section'] = esc_attr__('Social Icons', 'pet-rescue');
		
		break;
	}
	
	return $sections;
} 


function cmsms_options_style_fields($set_tab = false) {
	if ($set_tab) {
		$tab = $set_tab;
	} else {
		$tab = cmsms_get_the_tab();
	}
	
	$options = array();
	
	
	switch ($tab) {
	case 'logo':
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_type', 
			'title' => esc_html__('Logo Type', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'image', 
			'choices' => array( 
				esc_html__('Image', 'pet-rescue') . '|image', 
				esc_html__('Text', 'pet-rescue') . '|text' 
			) 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_url', 
			'title' => esc_html__('Logo Image', 'pet-rescue'), 
			'desc' => esc_html__('Choose your website logo image.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/logo.png', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_url_retina', 
			'title' => esc_html__('Retina Logo Image', 'pet-rescue'), 
			'desc' => esc_html__('Choose logo image for retina displays. Logo for Retina displays should be twice the size of the default one.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/logo_retina.png', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_title', 
			'title' => esc_html__('Logo Title', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'text', 
			'std' => ((get_bloginfo('name')) ? get_bloginfo('name') : CMSMS_FULLNAME), 
			'class' => 'nohtml' 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_subtitle', 
			'title' => esc_html__('Logo Subtitle', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'text', 
			'std' => '', 
			'class' => 'nohtml' 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_custom_color', 
			'title' => esc_html__('Custom Text Colors', 'pet-rescue'), 
			'desc' => esc_html__('enable', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 0 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_title_color', 
			'title' => esc_html__('Logo Title Color', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'rgba', 
			'std' => '' 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_logo_subtitle_color', 
			'title' => esc_html__('Logo Subtitle Color', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'rgba', 
			'std' => '' 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_favicon', 
			'title' => esc_html__('Favicon', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'logo_section', 
			'id' => CMSMS_SHORTNAME . '_favicon_url', 
			'title' => esc_html__('Favicon URL', 'pet-rescue'), 
			'desc' => esc_html__('Choose your website favicon image url.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/favicon.ico', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		break;
	case 'bg':
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_col', 
			'title' => esc_html__('Background Color', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'color', 
			'std' => '#e3ded2' 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_img_enable', 
			'title' => esc_html__('Background Image Visibility', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_img', 
			'title' => esc_html__('Background Image', 'pet-rescue'), 
			'desc' => esc_html__('Choose your custom website background image url.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/bg.png', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_rep', 
			'title' => esc_html__('Background Repeat', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'no-repeat', 
			'choices' => array( 
				esc_html__('No Repeat', 'pet-rescue') . '|no-repeat', 
				esc_html__('Repeat Horizontally', 'pet-rescue') . '|repeat-x', 
				esc_html__('Repeat Vertically', 'pet-rescue') . '|repeat-y', 
				esc_html__('Repeat', 'pet-rescue') . '|repeat' 
			) 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_pos', 
			'title' => esc_html__('Background Position', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'select', 
			'std' => 'top center', 
			'choices' => array( 
				esc_html__('Top Left', 'pet-rescue') . '|top left', 
				esc_html__('Top Center', 'pet-rescue') . '|top center', 
				esc_html__('Top Right', 'pet-rescue') . '|top right', 
				esc_html__('Center Left', 'pet-rescue') . '|center left', 
				esc_html__('Center Center', 'pet-rescue') . '|center center', 
				esc_html__('Center Right', 'pet-rescue') . '|center right', 
				esc_html__('Bottom Left', 'pet-rescue') . '|bottom left', 
				esc_html__('Bottom Center', 'pet-rescue') . '|bottom center', 
				esc_html__('Bottom Right', 'pet-rescue') . '|bottom right' 
			) 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_att', 
			'title' => esc_html__('Background Attachment', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'scroll', 
			'choices' => array( 
				esc_html__('Scroll', 'pet-rescue') . '|scroll', 
				esc_html__('Fixed', 'pet-rescue') . '|fixed' 
			) 
		);
		
		$options[] = array( 
			'section' => 'bg_section', 
			'id' => CMSMS_SHORTNAME . '_bg_size', 
			'title' => esc_html__('Background Size', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'auto', 
			'choices' => array( 
				esc_html__('Auto', 'pet-rescue') . '|auto', 
				esc_html__('Cover', 'pet-rescue') . '|cover', 
				esc_html__('Contain', 'pet-rescue') . '|contain' 
			) 
		);
		
		break;
	case 'header':
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_fixed_header', 
			'title' => esc_html__('Fixed Header', 'pet-rescue'), 
			'desc' => esc_html__('enable', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_heading_position', 
			'title' => esc_html__('Heading/Slider/Content Position', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'after_header', 
			'choices' => array( 
				esc_html__('Heading/Slider/Content After Header', 'pet-rescue') . '|after_header', 
				esc_html__('Heading/Slider/Content Under Header', 'pet-rescue') . '|under_header' 
			) 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_top_line', 
			'title' => esc_html__('Top Line', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 0 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_top_height', 
			'title' => esc_html__('Top Height', 'pet-rescue'), 
			'desc' => esc_html__('pixels', 'pet-rescue'), 
			'type' => 'number', 
			'std' => '35', 
			'min' => '30' 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_top_line_short_info', 
			'title' => esc_html__('Top Short Info', 'pet-rescue'), 
			'desc' => '<strong>' . esc_html__('HTML tags are allowed!', 'pet-rescue') . '</strong>', 
			'type' => 'textarea', 
			'std' => '', 
			'class' => '' 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_top_line_add_cont', 
			'title' => esc_html__('Top Additional Content', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'social', 
			'choices' => array( 
				esc_html__('None', 'pet-rescue') . '|none', 
				esc_html__('Top Line Social Icons', 'pet-rescue') . '|social', 
				esc_html__('Top Line Navigation (will be shown if set in Appearance - Menus tab)', 'pet-rescue') . '|nav' 
			) 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_styles', 
			'title' => esc_html__('Header Styles', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'r_nav', 
			'choices' => array( 
				esc_html__('Default Style', 'pet-rescue') . '|default', 
				esc_html__('Compact Style Left Navigation', 'pet-rescue') . '|l_nav', 
				esc_html__('Compact Style Right Navigation', 'pet-rescue') . '|r_nav', 
				esc_html__('Compact Style Center Navigation', 'pet-rescue') . '|c_nav'
			) 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_mid_height', 
			'title' => esc_html__('Header Middle Height', 'pet-rescue'), 
			'desc' => esc_html__('pixels', 'pet-rescue'), 
			'type' => 'number', 
			'std' => '110', 
			'min' => '80' 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_bot_height', 
			'title' => esc_html__('Header Bottom Height', 'pet-rescue'), 
			'desc' => esc_html__('pixels', 'pet-rescue'), 
			'type' => 'number', 
			'std' => '46', 
			'min' => '40' 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_search', 
			'title' => esc_html__('Header Search', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_add_cont', 
			'title' => esc_html__('Header Additional Content', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'cust_html', 
			'choices' => array( 
				esc_html__('None', 'pet-rescue') . '|none', 
				esc_html__('Header Social Icons', 'pet-rescue') . '|social', 
				esc_html__('Header Custom HTML', 'pet-rescue') . '|cust_html' 
			) 
		);
		
		$options[] = array( 
			'section' => 'header_section', 
			'id' => CMSMS_SHORTNAME . '_header_add_cont_cust_html', 
			'title' => esc_html__('Header Custom HTML', 'pet-rescue'), 
			'desc' => '<strong>' . esc_html__('HTML tags are allowed!', 'pet-rescue') . '</strong>', 
			'type' => 'textarea', 
			'std' => '', 
			'class' => '' 
		);
		
	if (class_exists('woocommerce')) {
		$options[] = array(
			'section' => 'header_section',
			'id' => CMSMS_SHORTNAME . '_woocommerce_cart_dropdown',
			'title' => esc_html__('Disable WooCommerce Cart', 'pet-rescue'),
			'desc' => '',
			'type' => 'checkbox',
			'std' => 0
		);
	}
		
		break;
	case 'content':
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_layout', 
			'title' => esc_html__('Layout Type by Default', 'pet-rescue'), 
			'desc' => esc_html__('Choosing layout with a sidebar please make sure to add widgets to the Sidebar in the Appearance - Widgets tab. The empty sidebar won\'t be displayed.', 'pet-rescue'), 
			'type' => 'radio_img', 
			'std' => 'r_sidebar', 
			'choices' => array( 
				esc_html__('Right Sidebar', 'pet-rescue') . '|' . get_template_directory_uri() . '/framework/admin/inc/img/sidebar_r.jpg' . '|r_sidebar', 
				esc_html__('Left Sidebar', 'pet-rescue') . '|' . get_template_directory_uri() . '/framework/admin/inc/img/sidebar_l.jpg' . '|l_sidebar', 
				esc_html__('Full Width', 'pet-rescue') . '|' . get_template_directory_uri() . '/framework/admin/inc/img/fullwidth.jpg' . '|fullwidth' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_alignment', 
			'title' => esc_html__('Heading Alignment by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'left', 
			'choices' => array( 
				esc_html__('Left', 'pet-rescue') . '|left', 
				esc_html__('Right', 'pet-rescue') . '|right', 
				esc_html__('Center', 'pet-rescue') . '|center' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_scheme', 
			'title' => esc_html__('Heading Color Scheme by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'select_scheme', 
			'std' => 'first', 
			'choices' => cmsms_color_schemes_list() 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_image_enable', 
			'title' => esc_html__('Heading Background Image Visibility by Default', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 0 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_image', 
			'title' => esc_html__('Heading Background Image by Default', 'pet-rescue'), 
			'desc' => esc_html__('Choose your custom heading background image by default.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_repeat', 
			'title' => esc_html__('Heading Background Repeat by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'no-repeat', 
			'choices' => array( 
				esc_html__('No Repeat', 'pet-rescue') . '|no-repeat', 
				esc_html__('Repeat Horizontally', 'pet-rescue') . '|repeat-x', 
				esc_html__('Repeat Vertically', 'pet-rescue') . '|repeat-y', 
				esc_html__('Repeat', 'pet-rescue') . '|repeat' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_attachment', 
			'title' => esc_html__('Heading Background Attachment by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'scroll', 
			'choices' => array( 
				esc_html__('Scroll', 'pet-rescue') . '|scroll', 
				esc_html__('Fixed', 'pet-rescue') . '|fixed' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_size', 
			'title' => esc_html__('Heading Background Size by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'cover', 
			'choices' => array( 
				esc_html__('Auto', 'pet-rescue') . '|auto', 
				esc_html__('Cover', 'pet-rescue') . '|cover', 
				esc_html__('Contain', 'pet-rescue') . '|contain' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_bg_color', 
			'title' => esc_html__('Heading Background Color Overlay by Default', 'pet-rescue'), 
			'desc' => esc_html__('color transparency (percentage)', 'pet-rescue'),  
			'type' => 'rgba', 
			'std' => '#8e393d|100' 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_heading_height', 
			'title' => esc_html__('Heading Height by Default', 'pet-rescue'), 
			'desc' => esc_html__('pixels', 'pet-rescue'), 
			'type' => 'number', 
			'std' => '70', 
			'min' => '0' 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_breadcrumbs', 
			'title' => esc_html__('Breadcrumbs Visibility by Default', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_breadcrumbs_alignment', 
			'title' => esc_html__('Breadcrumbs Alignment by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'left', 
			'choices' => array( 
				esc_html__('Left', 'pet-rescue') . '|left', 
				esc_html__('Right', 'pet-rescue') . '|right', 
				esc_html__('Center', 'pet-rescue') . '|center' 
			) 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_bottom_scheme', 
			'title' => esc_html__('Bottom Color Scheme', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'select_scheme', 
			'std' => 'default', 
			'choices' => cmsms_color_schemes_list() 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_bottom_sidebar', 
			'title' => esc_html__('Bottom Sidebar Visibility by Default', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue') . '<br><br>' . esc_html__('Please make sure to add widgets in the Appearance - Widgets tab. The empty sidebar won\'t be displayed.', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 0 
		);
		
		$options[] = array( 
			'section' => 'content_section', 
			'id' => CMSMS_SHORTNAME . '_bottom_sidebar_layout', 
			'title' => esc_html__('Bottom Sidebar Layout by Default', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'select', 
			'std' => '131313', 
			'choices' => array( 
				'1/1|11', 
				'1/2 + 1/2|1212', 
				'1/3 + 2/3|1323', 
				'2/3 + 1/3|2313', 
				'1/4 + 3/4|1434', 
				'3/4 + 1/4|3414', 
				'1/3 + 1/3 + 1/3|131313', 
				'1/2 + 1/4 + 1/4|121414', 
				'1/4 + 1/2 + 1/4|141214', 
				'1/4 + 1/4 + 1/2|141412', 
				'1/4 + 1/4 + 1/4 + 1/4|14141414' 
			) 
		);
		
		break;
	case 'footer':
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_scheme', 
			'title' => esc_html__('Footer Color Scheme', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'select_scheme', 
			'std' => 'footer', 
			'choices' => cmsms_color_schemes_list() 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_type', 
			'title' => esc_html__('Footer Type', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'default', 
			'choices' => array( 
				esc_html__('Default', 'pet-rescue') . '|default', 
				esc_html__('Small', 'pet-rescue') . '|small' 
			) 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_additional_content', 
			'title' => esc_html__('Footer Additional Content', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'radio', 
			'std' => 'social', 
			'choices' => array( 
				esc_html__('None', 'pet-rescue') . '|none', 
				esc_html__('Footer Navigation (will be shown if set in Appearance - Menus tab)', 'pet-rescue') . '|nav', 
				esc_html__('Social Icons', 'pet-rescue') . '|social', 
				esc_html__('Custom HTML', 'pet-rescue') . '|text' 
			) 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_fixed_footer', 
			'title' => esc_html__('Fixed Footer', 'pet-rescue'), 
			'desc' => esc_html__('enable', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_height', 
			'title' => esc_html__('Footer Height', 'pet-rescue'), 
			'desc' => esc_html__('pixels', 'pet-rescue'), 
			'type' => 'number', 
			'std' => '450', 
			'min' => '200' 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_logo', 
			'title' => esc_html__('Footer Logo', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_logo_url', 
			'title' => esc_html__('Footer Logo', 'pet-rescue'), 
			'desc' => esc_html__('Choose your website footer logo image.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/logo_footer.png', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_logo_url_retina', 
			'title' => esc_html__('Footer Logo for Retina', 'pet-rescue'), 
			'desc' => esc_html__('Choose your website footer logo image for retina.', 'pet-rescue'), 
			'type' => 'upload', 
			'std' => '|' . get_template_directory_uri() . '/img/logo_footer_retina.png', 
			'frame' => 'select', 
			'multiple' => false 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_nav', 
			'title' => esc_html__('Footer Navigation', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_social', 
			'title' => esc_html__('Footer Social Icons', 'pet-rescue'), 
			'desc' => esc_html__('show', 'pet-rescue'), 
			'type' => 'checkbox', 
			'std' => 1 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_html', 
			'title' => esc_html__('Footer Custom HTML', 'pet-rescue'), 
			'desc' => '<strong>' . esc_html__('HTML tags are allowed!', 'pet-rescue') . '</strong>', 
			'type' => 'textarea', 
			'std' => '', 
			'class' => '' 
		);
		
		$options[] = array( 
			'section' => 'footer_section', 
			'id' => CMSMS_SHORTNAME . '_footer_copyright', 
			'title' => esc_html__('Copyright Text', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'text', 
			'std' => CMSMS_FULLNAME . ' &copy; ' . date('Y') . ' | ' . esc_html__('All Rights Reserved', 'pet-rescue'), 
			'class' => 'nohtml' 
		);
		
		break;
	case 'icon':
		$options[] = array( 
			'section' => 'icon_section', 
			'id' => CMSMS_SHORTNAME . '_social_icons', 
			'title' => esc_html__('Social Icons', 'pet-rescue'), 
			'desc' => '', 
			'type' => 'social', 
			'std' => array( 
				'cmsms-icon-twitter-circled|#|' . __('Twitter', 'pet-rescue') . '|true', 
				'cmsms-icon-facebook-circled|#|' . __('Facebook', 'pet-rescue') . '|true', 
				'cmsms-icon-gplus-circled|#|' . __('Google+', 'pet-rescue') . '|true', 
				'cmsms-icon-vimeo-circled|#|' . __('Vimeo', 'pet-rescue') . '|true', 
				'cmsms-icon-skype-circled|#|' . __('Skype', 'pet-rescue') . '|true' 
			) 
		);
		
		break;
	}
	
	return $options;
}


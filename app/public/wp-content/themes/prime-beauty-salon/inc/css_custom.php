<?php

$prime_beauty_salon_custom_css = "";

$prime_beauty_salon_primary_color = get_theme_mod('prime_beauty_salon_primary_color');

/*------------------ Primary Global Color -----------*/

if ($prime_beauty_salon_primary_color) {
  $prime_beauty_salon_custom_css .= ':root {';
  $prime_beauty_salon_custom_css .= '--primary-color: ' . esc_attr($prime_beauty_salon_primary_color) . ' !important;';
  $prime_beauty_salon_custom_css .= '} ';
}

/*-------------------- Container Width-------------------*/

$prime_beauty_salon_theme_width = get_theme_mod( 'prime_beauty_salon_theme_width','full-width');

if($prime_beauty_salon_theme_width == 'full-width'){
$prime_beauty_salon_custom_css .='body{';
	$prime_beauty_salon_custom_css .='max-width: 100% !important;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_theme_width == 'container'){
$prime_beauty_salon_custom_css .='body{';
	$prime_beauty_salon_custom_css .='width: 80% !important; padding-right: 15px; padding-left: 15px;  margin-right: auto !important; margin-left: auto !important;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_theme_width == 'container-fluid'){
$prime_beauty_salon_custom_css .='body{';
	$prime_beauty_salon_custom_css .='width: 95% !important;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
$prime_beauty_salon_custom_css .='}';
}

/*-------------------- Single Post Alignment-------------------*/

$prime_beauty_salon_single_post_align = get_theme_mod( 'prime_beauty_salon_single_post_align','left-align');

if($prime_beauty_salon_single_post_align == 'left-align'){
$prime_beauty_salon_custom_css .='#featured-posts .entry-container{';
	$prime_beauty_salon_custom_css .='text-align: left';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_single_post_align == 'right-align'){
$prime_beauty_salon_custom_css .='#featured-posts .entry-container{';
	$prime_beauty_salon_custom_css .='text-align: right';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_single_post_align == 'center-align'){
$prime_beauty_salon_custom_css .='#featured-posts .entry-container{';
	$prime_beauty_salon_custom_css .='text-align: center';
$prime_beauty_salon_custom_css .='}';
}

/*-------------------- Scroll Top Alignment-------------------*/

$prime_beauty_salon_scroll_top_alignment = get_theme_mod( 'prime_beauty_salon_scroll_top_alignment','right-align');

if($prime_beauty_salon_scroll_top_alignment == 'right-align'){
$prime_beauty_salon_custom_css .='#button{';
	$prime_beauty_salon_custom_css .='right: 5%;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_scroll_top_alignment == 'center-align'){
$prime_beauty_salon_custom_css .='#button{';
	$prime_beauty_salon_custom_css .='right:0; left:0; margin: 0 auto;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_scroll_top_alignment == 'left-align'){
$prime_beauty_salon_custom_css .='#button{';
	$prime_beauty_salon_custom_css .='left: 5%;';
$prime_beauty_salon_custom_css .='}';
}

/*-------------------- Archive Page Pagination Alignment-------------------*/

$prime_beauty_salon_archive_pagination_alignment = get_theme_mod( 'prime_beauty_salon_archive_pagination_alignment','left-align');

if($prime_beauty_salon_archive_pagination_alignment == 'right-align'){
$prime_beauty_salon_custom_css .='nav.navigation.pagination{';
	$prime_beauty_salon_custom_css .='text-align: right;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_archive_pagination_alignment == 'center-align'){
$prime_beauty_salon_custom_css .='nav.navigation.pagination{';
	$prime_beauty_salon_custom_css .='text-align: center;';
$prime_beauty_salon_custom_css .='}';
}else if($prime_beauty_salon_archive_pagination_alignment == 'left-align'){
$prime_beauty_salon_custom_css .='nav.navigation.pagination{';
	$prime_beauty_salon_custom_css .='text-align: left;';
$prime_beauty_salon_custom_css .='}';
}